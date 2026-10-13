<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use App\Models\Order;
use App\Services\Cart;
use App\Services\PlaceOrder;
use App\Services\IyzicoCheckout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

new #[Layout('components.layouts.frontend')] class extends Component {
    public string $shippingAddress = '';
    public string $guestName = '';
    public string $guestEmail = '';
    public string $guestPhone = '';
    public string $guestPassword = '';
    public string $city = '';
    public string $identityNumber = '';
    
    // Virtual properties for the card so it doesn't error out if wire:model is used
    public string $cardNumber = '';
    public string $cardHolder = '';
    public string $cardMonth = '';
    public string $cardYear = '';
    public string $cardCvv = '';

    #[Locked]
    public string $checkoutToken = '';
    #[Locked]
    public int $quotedCents = 0;
    
    public string $threeDSHtml = '';
    public bool $kvkk = false;

    public function mount(): void
    {
        if (Auth::check()) {
            $this->guestName = Auth::user()->name;
            $this->guestEmail = Auth::user()->email;
            $this->guestPhone = Auth::user()->phone ?? '';
        }
        $this->checkoutToken = session('checkout_token', (string) Str::uuid());
        session(['checkout_token' => $this->checkoutToken]);
        $this->quotedCents = (int) round(app(Cart::class)->total() * 100);
    }

    public function getCartItemsProperty(): array { return app(Cart::class)->items(); }
    public function getCartTotalProperty(): float { return app(Cart::class)->total(); }
    public function getPaymentReadyProperty(): bool { return app(IyzicoCheckout::class)->configured(); }

    public function checkout(): void
    {
        $this->resetValidation();
        $gateway = app(IyzicoCheckout::class);
        if (!$gateway->configured()) {
            $this->addError('checkout', 'Online ödeme şu anda kullanıma açık değil. Sipariş için lütfen bizimle iletişime geçin.');
            return;
        }
        if (!session('cart')) {
            $this->addError('cart', 'Sepetiniz boş. Önce bir ürün ekleyiniz.');
            return;
        }
        abort_unless(hash_equals((string) session('checkout_token'), $this->checkoutToken), 419);
        $this->validate([
            'guestName' => ['required', 'string', 'max:120', 'regex:/^\S+\s+\S+/u'],
            'guestEmail' => 'required|email|max:190'.(Auth::check() ? '' : '|unique:users,email'),
            'guestPhone' => ['required', 'regex:/^\+?[0-9 ()-]{10,20}$/'],
            'guestPassword' => Auth::check() ? 'nullable' : 'required|string|min:8|max:72',
            'shippingAddress' => 'required|string|min:10|max:1000',
            'city' => 'required|string|min:2|max:100',
            'identityNumber' => 'required|digits:11',
            'cardNumber' => 'required|string',
            'cardHolder' => 'required|string|max:100',
            'cardMonth' => 'required|digits:2',
            'cardYear' => 'required|digits:4',
            'cardCvv' => 'required|digits_between:3,4',
            'kvkk' => 'accepted'
        ], [
            'guestEmail.unique' => 'Bu e-posta ile bir hesabınız var. Lütfen giriş yapınız.',
            'guestName.regex' => 'Adınızı ve soyadınızı yazınız.',
            'cardMonth.required' => 'Ay seçiniz.',
            'cardYear.required' => 'Yıl seçiniz.',
            'cardNumber.required' => 'Kart numarası giriniz.',
            'cardCvv.required' => 'CVV giriniz.',
            'cardHolder.required' => 'Kart üzerindeki ismi giriniz.',
            'kvkk.accepted' => 'Siparişi tamamlamak için KVKK sözleşmesini onaylamalısınız.'
        ]);

        $cleanCardNumber = preg_replace('/\D/', '', $this->cardNumber);
        if (strlen($cleanCardNumber) < 15 || strlen($cleanCardNumber) > 16) {
            $this->addError('cardNumber', 'Geçersiz kart numarası.');
            return;
        }
        $currentCents = (int) round(app(Cart::class)->total() * 100);
        if ($currentCents !== $this->quotedCents) {
            $this->quotedCents = $currentCents;
            $this->addError('cart', 'Sepet tutarı değişti. Güncel toplamı kontrol edip tekrar devam ediniz.');
            return;
        }
        $order = null;
        try {
            $order = app(PlaceOrder::class)->create(session('cart'), [
                'name' => $this->guestName, 'email' => $this->guestEmail, 'phone' => $this->guestPhone,
                'address' => $this->shippingAddress, 'password' => $this->guestPassword,
            ], Auth::user(), $this->checkoutToken, $this->quotedCents);
            // Commit account and order before authenticating the new customer.
            if (!Auth::check()) {
                Auth::login($order->user);
                session()->regenerate();
            }
            DB::transaction(function () use ($order, $gateway, $cleanCardNumber) {
                $locked = Order::lockForUpdate()->findOrFail($order->id);
                if ($locked->status !== 'pending') throw new \RuntimeException('Sipariş artık ödeme beklemiyor.');
                if (!$locked->payment_token) {
                    $response = $gateway->initialize($locked, $this->identityNumber, $this->city, request()->ip(), [
                        'cardHolderName' => $this->cardHolder,
                        'cardNumber' => $cleanCardNumber,
                        'expireMonth' => $this->cardMonth,
                        'expireYear' => $this->cardYear,
                        'cvc' => $this->cardCvv,
                    ]);
                    $locked->update(['payment_method' => 'iyzico']);
                    $this->threeDSHtml = base64_decode($response['threeDSHtmlContent']);
                }
            });
            if ($this->threeDSHtml) {
                return; // HTML rendered in view, waiting for 3D redirect
            }
            $this->identityNumber = $this->guestPassword = '';
            session()->forget(['cart', 'product_stock', 'checkout_token']);
            $this->dispatch('cart-updated');
            $this->redirect($order->fresh()->payment_url);
        } catch (\Illuminate\Validation\ValidationException $e) {
            foreach ($e->errors() as $key => $messages) $this->addError($key, $messages[0]);
        } catch (\Throwable $e) {
            if ($order) {
                DB::transaction(function () use ($order) {
                    $locked = Order::lockForUpdate()->findOrFail($order->id);
                    if (!$locked->payment_token && $locked->status === 'pending') {
                        $locked->releaseStock();
                        $locked->update(['status' => 'cancelled']);
                    }
                });
            }
            $this->identityNumber = $this->guestPassword = '';
            $this->checkoutToken = (string) Str::uuid();
            session(['checkout_token' => $this->checkoutToken]);
            \Illuminate\Support\Facades\Log::error('Ödeme Hatası: ' . $e->getMessage());
            if (isset($e->response)) { \Illuminate\Support\Facades\Log::error('Iyzico Yanıt: ' . $e->response->body()); }
            $this->addError('checkout', 'Ödeme sayfası açılamadı. Sepetiniz korundu; lütfen tekrar deneyiniz. (Hata: ' . $e->getMessage() . ')');
        }
    }
}; ?>

<div class="payment-page-container">
    <style>
        @import url('https://fonts.googleapis.com/css?family=Source+Code+Pro:400,500,600,700|Source+Sans+Pro:400,600,700&display=swap');

        .payment-page-container {
            background: linear-gradient(135deg, #fdf6f0 0%, #f5e8e0 50%, #ede0d8 100%);
            font-family: 'Source Sans Pro', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding-top: 80px;
            padding-bottom: 40px;
        }

        .threeds-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(255, 255, 255, 0.95);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .payment-wrapper {
            display: flex;
            flex-direction: row;
            gap: 20px;
            padding: 20px 15px;
            width: 100%;
            max-width: 1200px;
            align-items: flex-start;
        }

        @media screen and (max-width: 1024px) {
            .payment-wrapper {
                flex-direction: column;
                align-items: center;
            }
        }

        /* Sol Taraftaki Form İçin */
        .info-form {
            flex: 1;
            width: 100%;
            max-width: 600px;
            background: #fff;
            box-shadow: 0 30px 60px 0 rgba(145, 28, 39, 0.12);
            border-radius: 10px;
            padding: 35px;
        }

        /* Sağ Taraftaki 3D Kart için */
        .card-form {
            flex: 1;
            width: 100%;
            max-width: 570px;
            position: relative;
        }

        /* Orijinal CSS Sınıfları */
        .card-list {
            margin-bottom: -130px;
            position: relative;
            z-index: 2;
            width: 430px;
            height: 270px;
            margin-left: auto;
            margin-right: auto;
            perspective: 1000px; 
        }

        @media screen and (max-width: 480px) {
            .card-list {
                width: 300px;
                height: 190px;
                margin-bottom: -90px;
            }
        }

        .card-item {
            width: 100%;
            height: 100%;
            border-radius: 15px;
            transform-style: preserve-3d;
            transition: transform 0.8s cubic-bezier(0.71, 0.03, 0.56, 0.85);
            box-shadow: 0 20px 60px 0 rgba(145, 28, 39, 0.35);
        }

        .card-item.is-flipped {
            transform: rotateY(180deg);
        }

        .card-item__side {
            border-radius: 15px;
            overflow: hidden;
            backface-visibility: hidden;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .card-item__side.-back {
            transform: rotateY(180deg);
        }

        .card-item__cover {
            height: 100%;
            background: linear-gradient(135deg, #6d1416 0%, #911c27 40%, #b52030 70%, #7a1a1a 100%);
            position: absolute;
            width: 100%;
            left: 0;
            top: 0;
            border-radius: 15px;
            overflow: hidden;
        }

        .card-item__bg {
            max-width: 100%;
            display: block;
            max-height: 100%;
            height: 100%;
            width: 100%;
            object-fit: cover;
        }

        .card-item__wrapper {
            font-family: 'Source Code Pro', monospace;
            padding: 25px 15px;
            position: relative;
            z-index: 4;
            height: 100%;
            text-shadow: 7px 6px 10px rgba(14, 42, 90, 0.8);
            user-select: none;
            box-sizing: border-box;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        @media screen and (max-width: 480px) {
            .card-item__wrapper {
                padding: 15px;
            }
        }

        .card-item__top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 20px;
            padding: 0 10px;
        }

        .card-item__chip { width: 60px; }
        @media screen and (max-width: 480px) { .card-item__chip { width: 40px; } }

        .card-item__typeImg { max-width: 100%; object-fit: contain; max-height: 45px; }
        @media screen and (max-width: 480px) { .card-item__typeImg { max-height: 30px; } }

        .card-item__number {
            font-weight: 500;
            line-height: 1;
            color: #fff;
            font-size: 27px;
            margin-bottom: 25px;
            display: inline-block;
            padding: 10px 15px;
        }

        @media screen and (max-width: 480px) {
            .card-item__number {
                font-size: 19px;
                margin-bottom: 15px;
                padding: 10px;
            }
        }

        .card-item__numberItem {
            width: 16px;
            display: inline-block;
            text-align: center;
        }
        .card-item__numberItem.-active { width: 30px; }
        @media screen and (max-width: 480px) {
            .card-item__numberItem { width: 11px; }
            .card-item__numberItem.-active { width: 20px; }
        }

        .card-item__content {
            color: #fff;
            display: flex;
            align-items: flex-start;
        }

        .card-item__info {
            max-width: calc(100% - 85px);
            padding: 10px 15px;
            font-weight: 500;
            display: block;
            width: 100%;
        }

        .card-item__holder, .card-item__dateTitle {
            opacity: 0.7;
            font-size: 13px;
            padding-bottom: 6px;
            font-family: 'Source Sans Pro', sans-serif;
        }

        .card-item__name {
            font-size: 18px;
            line-height: 1;
            white-space: nowrap;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            text-transform: uppercase;
        }
        @media screen and (max-width: 480px) { .card-item__name { font-size: 14px; } }

        .card-item__date {
            flex-wrap: wrap;
            font-size: 18px;
            margin-left: auto;
            padding: 10px;
            display: inline-flex;
            width: 80px;
            white-space: nowrap;
            flex-shrink: 0;
        }
        @media screen and (max-width: 480px) { .card-item__date { font-size: 14px; } }

        .card-item__band {
            background: rgba(0, 0, 19, 0.8);
            width: 100%;
            height: 50px;
            margin-top: 30px;
            position: relative;
            z-index: 2;
        }
        @media screen and (max-width: 480px) {
            .card-item__band { margin-top: 20px; height: 40px; }
        }

        .card-item__cvv {
            text-align: right;
            position: relative;
            z-index: 2;
            padding: 15px;
        }

        .card-item__cvvTitle {
            padding-right: 10px;
            font-size: 15px;
            font-weight: 500;
            color: #fff;
            margin-bottom: 5px;
            font-family: 'Source Sans Pro', sans-serif;
        }

        .card-item__cvvBand {
            height: 45px;
            background: #fff;
            margin-bottom: 30px;
            text-align: right;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 10px;
            color: #3d1010;
            font-size: 18px;
            border-radius: 4px;
            box-shadow: 0px 10px 20px -7px rgba(145, 28, 39, 0.25);
        }
        @media screen and (max-width: 480px) {
            .card-item__cvvBand { height: 40px; margin-bottom: 20px; }
        }

        .card-item__type {
            display: flex;
            justify-content: flex-end;
            padding-right: 15px;
        }

        .card-form__inner {
            background: #fff;
            box-shadow: 0 30px 60px 0 rgba(145, 28, 39, 0.12);
            border-radius: 10px;
            padding: 35px;
            padding-top: 150px;
        }

        @media screen and (max-width: 480px) {
            .card-form__inner { padding-top: 120px; padding-left: 20px; padding-right: 20px;}
        }

        .card-input {
            margin-bottom: 12px;
        }

        .card-input__label {
            font-size: 14px;
            margin-bottom: 5px;
            font-weight: 600;
            color: #3d1010;
            width: 100%;
            display: block;
        }

        .card-input__input {
            width: 100%;
            height: 40px;
            border-radius: 5px;
            box-shadow: none;
            border: 1px solid #e5c5c0;
            transition: all 0.3s ease-in-out;
            font-size: 16px;
            padding: 5px 15px;
            background: none;
            color: #3d1010;
            font-family: 'Source Sans Pro', sans-serif;
            box-sizing: border-box;
        }

        .card-input__input:focus {
            outline: none;
            border-color: #911c27;
            box-shadow: 0px 10px 20px -13px rgba(145, 28, 39, 0.35);
        }

        .card-form__row {
            display: flex;
            align-items: flex-start;
            margin-left: -15px;
            margin-right: -15px;
        }

        .card-form__col {
            flex: auto;
            padding: 0 15px;
        }

        .card-form__col.-cvv {
            max-width: 150px;
        }

        .card-form__group {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .card-form__button {
            width: 100%;
            height: 55px;
            background: #911c27;
            border: none;
            border-radius: 5px;
            font-size: 20px;
            font-weight: 600;
            font-family: 'Source Sans Pro', sans-serif;
            box-shadow: 3px 10px 20px 0px rgba(145, 28, 39, 0.35);
            color: #fff;
            margin-top: 20px;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-form__button:hover {
            background: #6d1416;
            box-shadow: 3px 12px 25px 0px rgba(109, 20, 22, 0.45);
            transform: translateY(-1px);
        }

        select.card-input__input {
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23911c27' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
        }
    </style>

    <div class="payment-wrapper">
        
        @if($threeDSHtml)
            <div class="threeds-overlay" x-data x-init="setTimeout(() => { let f = $el.querySelector('form'); if(f) f.submit(); }, 500)">
                <h2 style="margin-bottom: 20px; color: #911c27; font-size: 24px;">Güvenli Ödeme Sayfasına Yönlendiriliyorsunuz...</h2>
                <div id="threeds-container">
                    {!! $threeDSHtml !!}
                </div>
            </div>
        @endif

        <!-- SOL SÜTUN: İletişim, Adres ve Sepet -->
        <div class="info-form">
            <h2 class="text-2xl font-black text-[#911c27] mb-6" style="font-family: 'Source Sans Pro', sans-serif; font-size: 24px; font-weight: 900; color: #911c27; margin-bottom: 24px;">İletişim & Teslimat</h2>
            
            @unless($this->paymentReady)
                <p role="status" class="text-red-600 mb-4 bg-red-50 p-3 rounded-lg border border-red-200">Online ödeme henüz kullanıma açık değil. Sipariş için <a href="{{ route('home') }}#contact" class="underline font-bold">bizimle iletişime geçin.</a></p>
            @endunless
            
            <div class="card-form__row">
                <div class="card-form__col">
                    <div class="card-input" wire:ignore.self>
                        <label for="guestName" class="card-input__label">Ad Soyad</label>
                        <input type="text" id="guestName" wire:model="guestName" class="card-input__input" autocomplete="name">
                        @error('guestName') <span class="text-red-500 text-sm mt-1" style="color: #e53e3e; font-size: 12px;">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="card-form__col">
                    <div class="card-input" wire:ignore.self>
                        <label for="guestEmail" class="card-input__label">E-Posta Adresi</label>
                        <input type="email" id="guestEmail" wire:model="guestEmail" class="card-input__input" autocomplete="email">
                        @error('guestEmail') <span class="text-red-500 text-sm mt-1" style="color: #e53e3e; font-size: 12px;">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="card-form__row">
                <div class="card-form__col">
                    <div class="card-input" wire:ignore.self>
                        <label for="guestPhone" class="card-input__label">Telefon Numarası</label>
                        <input type="tel" id="guestPhone" wire:model="guestPhone" class="card-input__input" autocomplete="tel">
                        @error('guestPhone') <span class="text-red-500 text-sm mt-1" style="color: #e53e3e; font-size: 12px;">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="card-form__col">
                    <div class="card-input">
                        <label for="city" class="card-input__label">Şehir</label>
                        <input id="city" wire:model="city" class="card-input__input" autocomplete="address-level1">
                        @error('city') <p style="color: #e53e3e; font-size: 12px;">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="card-input" wire:ignore.self>
                <label for="shippingAddress" class="card-input__label">Teslimat Adresi</label>
                <textarea id="shippingAddress" wire:model="shippingAddress" class="card-input__input" style="height: 60px; resize: none; padding-top: 10px;" autocomplete="off" placeholder="Açık adresinizi giriniz..."></textarea>
                @error('shippingAddress') <span class="text-red-500 text-sm mt-1" style="color: #e53e3e; font-size: 12px;">{{ $message }}</span> @enderror
            </div>

            <div class="card-input">
                <label for="identityNumber" class="card-input__label">T.C. Kimlik Numarası <span style="font-size: 11px; font-weight: normal; color: #777;">(Fatura ve güvenlik için)</span></label>
                <input id="identityNumber" wire:model="identityNumber" class="card-input__input" inputmode="numeric" maxlength="11" autocomplete="off">
                @error('identityNumber') <p style="color: #e53e3e; font-size: 12px;">{{ $message }}</p> @enderror
            </div>
            @guest
            <div class="card-input">
                <label for="guestPassword" class="card-input__label">Hesap Şifresi <span style="font-size: 11px; font-weight: normal; color: #777;">(Sipariş takibi için hesabınız oluşturulacak)</span></label>
                <input type="password" id="guestPassword" wire:model="guestPassword" class="card-input__input" autocomplete="new-password">
                @error('guestPassword') <p style="color: #e53e3e; font-size: 12px;">{{ $message }}</p> @enderror
            </div>
            @endguest

            <div id="order-summary" style="margin-top: 16px; padding-top: 16px; border-top: 1px solid #eee;">
                <h3 class="card-input__label" style="font-size: 16px; color: #911c27;">Sipariş Özeti</h3>
                <div style="max-height: 120px; overflow-y: auto; margin-bottom: 12px; font-size: 14px; color: #444;">
                @forelse ($this->cartItems as $item)
                    <div style="display: flex; justify-content: space-between; padding: 4px 0; border-bottom: 1px solid #f5f5f5;">
                        <span>{{ $item['name'] ?? 'Ürün' }} <span style="color: #999;">x{{ $item['quantity'] }}</span></span>
                        <span style="font-weight: 600;">₺{{ number_format(($item['price'] ?? 0) * $item['quantity'], 2, ',', '.') }}</span>
                    </div>
                @empty
                    <p>Sepetiniz boş.</p>
                @endforelse
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; background: #fafafa; padding: 12px; border-radius: 8px; border: 1px solid #eee;">
                    <span style="font-weight: bold; color: #333;">Genel Toplam:</span>
                    <span style="font-weight: 900; font-size: 20px; color: #911c27;">₺{{ number_format($this->cartTotal, 2, ',', '.') }}</span>
                </div>
            </div>

            <!-- KVKK Checkbox -->
            <div style="margin-top: 16px; padding: 16px; background: #fff; border-radius: 8px; border: 1px solid #e2e8f0; display: flex; flex-direction: column;">
                <div style="display: flex; align-items: flex-start; gap: 12px;">
                    <input type="checkbox" id="kvkk" wire:model="kvkk" style="margin-top: 4px; width: 20px; height: 20px; border-radius: 4px; border: 1px solid #cbd5e1; cursor: pointer;">
                    <label for="kvkk" style="font-size: 14px; color: #475569; line-height: 1.5; cursor: pointer; user-select: none;">
                        <button type="button" @click="$dispatch('open-modal', 'kvkk-modal')" style="color: #911c27; text-decoration: underline; font-weight: 700; cursor: pointer; background: transparent; border: none; padding: 0;">KVKK Aydınlatma Metni ve Gizlilik Sözleşmesi</button>'ni okudum, anladım ve kabul ediyorum.
                    </label>
                </div>
                @error('kvkk') <span style="color: #e53e3e; font-size: 13px; font-weight: bold; margin-top: 8px;">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- SAĞ SÜTUN: 3D Kart ve Ödeme -->
        <div class="card-form" wire:ignore.self>
            
            <!-- Kart Önizleme Kısmı -->
            <div class="card-list">
                <div class="card-item" id="cardItem">
                    <!-- Ön Yüz -->
                    <div class="card-item__side -front">
                        <div class="card-item__cover">
                            <img src="https://raw.githubusercontent.com/muhammederdem/credit-card-form/master/src/assets/images/21.jpeg" class="card-item__bg">
                        </div>
                        <div class="card-item__wrapper">
                            <div class="card-item__top">
                                <img src="https://raw.githubusercontent.com/muhammederdem/credit-card-form/master/src/assets/images/chip.png" class="card-item__chip">
                                <div class="card-item__type">
                                    <img src="https://raw.githubusercontent.com/muhammederdem/credit-card-form/master/src/assets/images/visa.png" alt="" class="card-item__typeImg">
                                </div>
                            </div>
                            
                            <div class="card-item__number" id="cardNumberDisplay">
                                <span class="card-item__numberItem">#</span><span class="card-item__numberItem">#</span><span class="card-item__numberItem">#</span><span class="card-item__numberItem">#</span>
                                <span class="card-item__numberItem -active"> </span>
                                <span class="card-item__numberItem">#</span><span class="card-item__numberItem">#</span><span class="card-item__numberItem">#</span><span class="card-item__numberItem">#</span>
                                <span class="card-item__numberItem -active"> </span>
                                <span class="card-item__numberItem">#</span><span class="card-item__numberItem">#</span><span class="card-item__numberItem">#</span><span class="card-item__numberItem">#</span>
                                <span class="card-item__numberItem -active"> </span>
                                <span class="card-item__numberItem">#</span><span class="card-item__numberItem">#</span><span class="card-item__numberItem">#</span><span class="card-item__numberItem">#</span>
                            </div>
                            
                            <div class="card-item__content">
                                <div class="card-item__info">
                                    <div class="card-item__holder">Kartın Üzerindeki İsim</div>
                                    <div class="card-item__name" id="cardNameDisplay">AD SOYAD</div>
                                </div>
                                <div class="card-item__date">
                                    <div class="card-item__dateTitle">Expires</div>
                                    <div>
                                        <span id="cardMonthDisplay">MM</span> / <span id="cardYearDisplay">YY</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Arka Yüz -->
                    <div class="card-item__side -back">
                        <div class="card-item__cover">
                            <img src="https://raw.githubusercontent.com/muhammederdem/credit-card-form/master/src/assets/images/21.jpeg" class="card-item__bg">
                        </div>
                        <div class="card-item__band"></div>
                        <div class="card-item__cvv">
                            <div class="card-item__cvvTitle">CVV</div>
                            <div class="card-item__cvvBand" id="cardCvvDisplay"></div>
                            <div class="card-item__type">
                                <img src="https://raw.githubusercontent.com/muhammederdem/credit-card-form/master/src/assets/images/visa.png" class="card-item__typeImg">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bilgi Giriş Formu (Kart Bilgileri) -->
            <div class="card-form__inner">
                <div class="card-input">
                    <label for="cardNumber" class="card-input__label">Kart Numarası</label>
                    <input type="text" id="cardNumber" wire:model="cardNumber" class="card-input__input" autocomplete="off" maxlength="19">
                </div>
                <div class="card-input">
                    <label for="cardName" class="card-input__label">Kartın Üzerindeki İsim</label>
                    <input type="text" id="cardName" wire:model="cardHolder" class="card-input__input" autocomplete="off">
                </div>
                <div class="card-form__row">
                    <div class="card-form__col">
                        <div class="card-form__group">
                            <div class="card-input">
                                <label for="cardMonth" class="card-input__label">Ay</label>
                                <select class="card-input__input" id="cardMonth" wire:model="cardMonth">
                                    <option value="" disabled selected>Ay</option>
                                    <option value="01">01</option>
                                    <option value="02">02</option>
                                    <option value="03">03</option>
                                    <option value="04">04</option>
                                    <option value="05">05</option>
                                    <option value="06">06</option>
                                    <option value="07">07</option>
                                    <option value="08">08</option>
                                    <option value="09">09</option>
                                    <option value="10">10</option>
                                    <option value="11">11</option>
                                    <option value="12">12</option>
                                </select>
                            </div>
                            <div class="card-input">
                                <label for="cardYear" class="card-input__label">Yıl</label>
                                <select class="card-input__input" id="cardYear" wire:model="cardYear">
                                    <option value="" disabled selected>Yıl</option>
                                    <option value="2024">2024</option>
                                    <option value="2025">2025</option>
                                    <option value="2026">2026</option>
                                    <option value="2027">2027</option>
                                    <option value="2028">2028</option>
                                    <option value="2029">2029</option>
                                    <option value="2030">2030</option>
                                    <option value="2031">2031</option>
                                    <option value="2032">2032</option>
                                    <option value="2033">2033</option>
                                    <option value="2034">2034</option>
                                    <option value="2035">2035</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-form__col -cvv">
                        <div class="card-input">
                            <label for="cardCvv" class="card-input__label">CVV</label>
                            <input type="text" id="cardCvv" wire:model="cardCvv" class="card-input__input" maxlength="4" autocomplete="off">
                        </div>
                    </div>
                </div>

                @error('cart') <p role="alert" style="color: #e53e3e; margin-top: 8px; margin-bottom: 8px; font-size: 14px;">{{ $message }}</p> @enderror
                @error('checkout') <p role="alert" style="color: #e53e3e; margin-top: 8px; margin-bottom: 8px; font-size: 14px;">{{ $message }}</p> @enderror
                @error('cardNumber') <p role="alert" style="color: #e53e3e; margin-top: 8px; margin-bottom: 8px; font-size: 14px;">{{ $message }}</p> @enderror
                @error('cardHolder') <p role="alert" style="color: #e53e3e; margin-top: 8px; margin-bottom: 8px; font-size: 14px;">{{ $message }}</p> @enderror
                @error('cardMonth') <p role="alert" style="color: #e53e3e; margin-top: 8px; margin-bottom: 8px; font-size: 14px;">{{ $message }}</p> @enderror
                @error('cardYear') <p role="alert" style="color: #e53e3e; margin-top: 8px; margin-bottom: 8px; font-size: 14px;">{{ $message }}</p> @enderror
                @error('cardCvv') <p role="alert" style="color: #e53e3e; margin-top: 8px; margin-bottom: 8px; font-size: 14px;">{{ $message }}</p> @enderror
                
                <button wire:click="checkout" wire:loading.attr="disabled" @disabled(!$this->paymentReady || empty($this->cartItems)) class="card-form__button">
                    <span wire:loading.remove>Ödemeyi Tamamla</span>
                    <span wire:loading>İşleniyor...</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 3D Card Animation Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cardNumberInput = document.getElementById('cardNumber');
            const cardNameInput = document.getElementById('cardName');
            const cardMonthInput = document.getElementById('cardMonth');
            const cardYearInput = document.getElementById('cardYear');
            const cardCvvInput = document.getElementById('cardCvv');

            const cardNumberDisplay = document.getElementById('cardNumberDisplay');
            const cardNameDisplay = document.getElementById('cardNameDisplay');
            const cardMonthDisplay = document.getElementById('cardMonthDisplay');
            const cardYearDisplay = document.getElementById('cardYearDisplay');
            const cardCvvDisplay = document.getElementById('cardCvvDisplay');
            
            const cardItem = document.getElementById('cardItem');

            if(!cardNumberInput) return;

            cardNumberInput.addEventListener('input', function(e) {
                let rawValue = e.target.value.replace(/\D/g, '');
                rawValue = rawValue.substring(0, 16);
                let formattedValue = rawValue.match(/.{1,4}/g)?.join(' ') || '';
                e.target.value = formattedValue;

                let displayHTML = '';
                for (let i = 0; i < 16; i++) {
                    if (i > 0 && i % 4 === 0) {
                        displayHTML += `<span class="card-item__numberItem -active"> </span>`;
                    }
                    if (rawValue[i]) {
                        displayHTML += `<span class="card-item__numberItem">${rawValue[i]}</span>`;
                    } else {
                        displayHTML += `<span class="card-item__numberItem">#</span>`;
                    }
                }
                cardNumberDisplay.innerHTML = displayHTML;
            });

            cardNameInput.addEventListener('input', function(e) {
                const nameValue = e.target.value.toLocaleUpperCase('tr-TR');
                cardNameDisplay.textContent = nameValue || 'AD SOYAD';
            });

            cardMonthInput.addEventListener('change', function(e) {
                cardMonthDisplay.textContent = e.target.value || 'MM';
            });

            cardYearInput.addEventListener('change', function(e) {
                const shortYear = e.target.value ? e.target.value.toString().slice(-2) : 'YY';
                cardYearDisplay.textContent = shortYear;
            });

            cardCvvInput.addEventListener('input', function(e) {
                let val = e.target.value.replace(/\D/g, '');
                e.target.value = val;
                cardCvvDisplay.textContent = val;
            });

            cardCvvInput.addEventListener('focus', function() {
                cardItem.classList.add('is-flipped');
            });

            cardCvvInput.addEventListener('blur', function() {
                cardItem.classList.remove('is-flipped');
            });
        });
    </script>
</div>

<!-- KVKK Modal -->
<div x-data="{ open: false }" 
     @open-modal.window="if ($event.detail === 'kvkk-modal') open = true"
     @keydown.escape.window="open = false"
     x-show="open" 
     style="display: none;" 
     class="fixed inset-0 z-50 flex items-center justify-center">
    
    <div x-show="open" x-transition.opacity class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="open = false"></div>
    
    <div x-show="open" 
         x-transition.scale.80 
         class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 max-h-[85vh] flex flex-col overflow-hidden z-10" style="font-family: 'Source Sans Pro', sans-serif;">
        
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50" style="padding: 24px; border-bottom: 1px solid #f3f4f6; display: flex; justify-content: space-between; align-items: center; background: #f9fafb;">
            <h3 class="text-xl font-bold text-[#911c27]" style="font-size: 20px; font-weight: 700; color: #911c27; margin: 0;">KVKK ve Gizlilik Sözleşmesi</h3>
            <button @click="open = false" style="background: transparent; border: none; cursor: pointer; color: #9ca3af;">
                <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <div class="p-6 overflow-y-auto text-sm text-gray-600 leading-relaxed space-y-4" style="padding: 24px; overflow-y: auto; font-size: 14px; color: #4b5563; line-height: 1.625; text-align: justify;">
            <p style="margin-bottom: 16px;"><strong>1. VERİ SORUMLUSUNUN KİMLİĞİ</strong><br>
            6698 sayılı Kişisel Verilerin Korunması Kanunu ("KVKK") uyarınca, kişisel verileriniz veri sorumlusu sıfatıyla IkuToys ("Şirket") tarafından aşağıda açıklanan kapsamda işlenebilecektir.</p>

            <p style="margin-bottom: 16px;"><strong>2. KİŞİSEL VERİLERİN İŞLENME AMACI</strong><br>
            Toplanan kişisel verileriniz (Ad, Soyad, İletişim, Adres, Sipariş, vb.); Şirketimiz tarafından sunulan ürün ve hizmetlerden (randevu oluşturma, ürün satın alma, özel dikim) faydalanmanız, siparişlerinizin yönetilmesi, yasal yükümlülüklerin yerine getirilmesi, müşteri ilişkileri yönetim süreçlerinin yürütülmesi ve hizmet kalitesinin artırılması amaçlarıyla KVKK'nın 5. ve 6. maddelerine uygun olarak işlenmektedir.</p>

            <p style="margin-bottom: 16px;"><strong>3. KİŞİSEL VERİLERİN KİMLERE VE HANGİ AMAÇLA AKTARILABİLECEĞİ</strong><br>
            Kişisel verileriniz; kanuni yükümlülüklerimizi yerine getirmek amacıyla yetkili kamu kurum ve kuruluşlarına, siparişinizin tarafınıza ulaştırılması amacıyla lojistik/kargo iş ortaklarımıza, ödeme işlemlerinin gerçekleştirilmesi amacıyla lisanslı ödeme kuruluşlarına (örn. Iyzico) ve hukuki süreçlerin yürütülmesi amacıyla hukuk danışmanlarımıza KVKK'nın 8. ve 9. maddeleri çerçevesinde aktarılabilecektir.</p>

            <p style="margin-bottom: 16px;"><strong>4. KİŞİSEL VERİ TOPLAMANIN YÖNTEMİ VE HUKUKİ SEBEBİ</strong><br>
            Kişisel verileriniz, web sitemiz üzerindeki başvuru ve ödeme formları, e-posta iletişimleri ve çerezler vasıtasıyla elektronik ortamda toplanmaktadır. Bu veriler KVKK madde 5/2 uyarınca "bir sözleşmenin kurulması veya ifasıyla doğrudan doğruya ilgili olması" ve "veri sorumlusunun hukuki yükümlülüğünü yerine getirebilmesi için zorunlu olması" hukuki sebeplerine dayanılarak işlenmektedir.</p>

            <p style="margin-bottom: 16px;"><strong>5. VERİ SAHİBİNİN HAKLARI</strong><br>
            KVKK'nın 11. maddesi uyarınca; kişisel verilerinizin işlenip işlenmediğini öğrenme, bilgi talep etme, eksik/yanlış işlenmişse düzeltilmesini isteme, kanunda öngörülen şartlar çerçevesinde silinmesini/yok edilmesini isteme haklarına sahipsiniz.</p>

            <p><em>İşbu kutucuğu işaretleyerek; yukarıda yer alan Aydınlatma Metni'ni okuduğunuzu, anladığınızı ve belirtilen şartlar dahilinde kişisel verilerinizin işlenmesine ve aktarılmasına açık rıza gösterdiğinizi kabul ve beyan edersiniz.</em></p>
        </div>
        
        <div class="p-4 border-t border-gray-100 bg-gray-50 text-right" style="padding: 16px; border-top: 1px solid #f3f4f6; background: #f9fafb; text-align: right;">
            <button @click="open = false" style="background: #911c27; color: white; padding: 8px 24px; border-radius: 8px; font-weight: bold; border: none; cursor: pointer;">Okudum, Kapat</button>
        </div>
    </div>
</div>
