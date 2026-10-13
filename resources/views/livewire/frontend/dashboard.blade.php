<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

new
#[Layout('components.layouts.frontend-inside')]
class extends Component {
    public string $tab = 'orders';
    public ?int $selectedOrderId = null;

    public function showOrder(int $id): void
    {
        Auth::user()->orders()->findOrFail($id);
        $this->selectedOrderId = $this->selectedOrderId === $id ? null : $id;
    }

    public function getSelectedOrderProperty()
    {
        return $this->selectedOrderId ? Auth::user()->orders()->with('items')->find($this->selectedOrderId) : null;
    }

    public function getOrdersProperty()
    {
        return Auth::user()->orders()->orderBy('created_at', 'desc')->get();
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    }
}; ?>

<div class="bg-gray-50 min-h-screen pt-24 pb-32 font-sans text-gray-900 selection:bg-[#911c27] selection:text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col lg:flex-row gap-12">
            
            <!-- Sidebar -->
            <div class="lg:w-1/4">
                <div class="sticky top-32 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                        <div class="w-14 h-14 bg-[#911c27] text-white rounded-full flex items-center justify-center font-black text-xl shadow-inner">
                            {{ substr(auth()->user()->name ?? 'K', 0, 1) }}
                        </div>
                        <div>
                            <h2 class="font-bold text-lg text-gray-900">{{ auth()->user()->name ?? 'Hoşgeldiniz' }}</h2>
                            <p class="text-sm text-gray-500">Iku Ailesi Üyesi</p>
                        </div>
                    </div>

                    <nav class="space-y-1">
                        <button wire:click="$set('tab', 'orders')" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-colors {{ $tab === 'orders' ? 'bg-red-50 text-[#911c27]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <svg class="w-5 h-5 {{ $tab === 'orders' ? 'text-[#911c27]' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                            Siparişlerim
                        </button>
                        
                        <button wire:click="$set('tab', 'favorites')" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-colors {{ $tab === 'favorites' ? 'bg-red-50 text-[#911c27]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <svg class="w-5 h-5 {{ $tab === 'favorites' ? 'text-[#911c27]' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                            Kayıtlı Tasarımlarım
                        </button>

                        <button wire:click="$set('tab', 'settings')" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-colors {{ $tab === 'settings' ? 'bg-red-50 text-[#911c27]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <svg class="w-5 h-5 {{ $tab === 'settings' ? 'text-[#911c27]' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            Hesap Ayarları
                        </button>

                        @if(auth()->user() && auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.dashboard') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-colors text-white bg-gray-900 hover:bg-black mt-2">
                            <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                            Yönetim Paneli (Admin)
                        </a>
                        @endif
                    </nav>

                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <button wire:click="logout" class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-sm font-semibold transition-colors text-red-600 bg-red-50 hover:bg-red-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                            Çıkış Yap
                        </button>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="lg:w-3/4">
                
                @if($tab === 'orders')
                    <div class="flex items-center justify-between mb-8">
                        <h1 class="text-3xl font-black text-gray-900">Siparişlerim</h1>
                    </div>

                    @if(session('temp_password'))
                        <div class="mb-8 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-md shadow-sm">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-yellow-800">
                                        Hesabınız Otomatik Olarak Oluşturuldu!
                                    </h3>
                                    <div class="mt-2 text-sm text-yellow-700">
                                        <p>Misafir olarak yaptığınız alışveriş sonucu sizin için bir hesap tanımladık. Hesabınıza daha sonra giriş yapabilmek için geçici şifreniz:</p>
                                        <p class="font-mono font-bold text-lg mt-1 tracking-widest text-[#911c27] bg-white px-3 py-1 inline-block rounded border border-yellow-200">{{ session('temp_password') }}</p>
                                        <p class="mt-2">Lütfen bu şifreyi kaydedin. Şifrenizi daha sonra <a href="#" wire:click.prevent="$set('tab', 'settings')" class="font-bold underline hover:text-yellow-900">Hesap Ayarları</a> bölümünden değiştirebilirsiniz.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                        @if($this->orders->isEmpty())
                            <div class="py-16 text-center flex flex-col items-center">
                                <div class="text-6xl mb-4">🧸</div>
                                <h3 class="text-xl font-bold text-gray-900">Henüz siparişiniz bulunmuyor.</h3>
                                <p class="text-gray-500 mt-2 mb-8">IkuToys'un benzersiz tasarımlarıyla tanışmak için hemen alışverişe başlayın.</p>
                                <a href="{{ route('products') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-bold rounded-xl shadow-sm text-white bg-[#911c27] hover:bg-[#6d1416] transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#911c27]">
                                    Alışverişe Başla
                                </a>
                            </div>
                        @else
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-gray-50 border-b border-gray-100 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                            <th class="py-4 px-6">Sipariş No</th>
                                            <th class="py-4 px-6">Tarih</th>
                                            <th class="py-4 px-6">Durum</th>
                                            <th class="py-4 px-6">Tutar</th>
                                            <th class="py-4 px-6 text-right">İşlem</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($this->orders as $order)
                                            <tr class="hover:bg-gray-50/50 transition-colors">
                                                <td class="py-5 px-6 font-semibold text-gray-900">#IKU-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                                                <td class="py-5 px-6 text-gray-500 text-sm">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                                                <td class="py-5 px-6">
                                                    @php
                                                        $color = match($order->status) {
                                                            'completed', 'teslim edildi' => 'bg-green-100 text-green-700',
                                                            'processing', 'hazırlanıyor' => 'bg-orange-100 text-orange-700',
                                                            'shipped', 'kargoda' => 'bg-blue-100 text-blue-700',
                                                            'cancelled', 'iptal' => 'bg-red-100 text-red-700',
                                                            default => 'bg-gray-100 text-gray-700',
                                                        };
                                                    @endphp
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $color }}">
                                                        {{ match($order->status) { 'pending' => 'Ödeme bekliyor', 'paid' => 'Ödendi', 'shipped' => 'Kargolandı', 'delivered' => 'Teslim edildi', 'cancelled' => 'İptal edildi', default => $order->status } }}
                                                    </span>
                                                </td>
                                                <td class="py-5 px-6 font-bold text-gray-900">₺{{ number_format($order->total_amount, 2, ',', '.') }}</td>
                                                <td class="py-5 px-6 text-right">
                                                    <button wire:click="showOrder({{ $order->id }})" class="text-[#911c27] hover:text-[#6d1416] font-bold text-sm bg-red-50 hover:bg-red-100 px-4 py-2 rounded-lg transition-colors">İncele</button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                @endif

                @if($tab === 'orders' && $this->selectedOrder)
                    @php($selected = $this->selectedOrder)
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mt-4">
                        <h3 class="font-bold mb-4">Sipariş #{{ $selected->id }}</h3>
                        @foreach($selected->items as $item)
                            <p class="mb-2">{{ $item->product_name ?? $item->product?->name ?? 'Ürün' }} × {{ $item->quantity }} — {{ implode(', ', $item->options ?? []) }} — ₺{{ number_format($item->total_price, 2, ',', '.') }}</p>
                        @endforeach
                        <p class="text-sm text-gray-600 mt-4">Teslimat: {{ $selected->shipping_address }}</p>
                        @if($selected->status === 'pending' && $selected->payment_url)
                            <a href="{{ $selected->payment_url }}" class="inline-block text-[#911c27] font-bold mt-4">iyzico ödeme sayfasına dön</a>
                        @endif
                    </div>
                @endif
                @if($tab === 'settings')
                    <div class="flex items-center justify-between mb-8">
                        <h1 class="text-3xl font-black text-gray-900">Hesap Ayarları</h1>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 max-w-2xl">
                        <form class="space-y-6">
                            
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Ad Soyad</label>
                                <input type="text" value="{{ auth()->user()->name }}" disabled class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-500 cursor-not-allowed focus:ring-0" />
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">E-Posta Adresi</label>
                                <input type="email" value="{{ auth()->user()->email }}" disabled class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-500 cursor-not-allowed focus:ring-0" />
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Teslimat Adresi</label>
                                <textarea rows="3" disabled class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-500 cursor-not-allowed focus:ring-0" placeholder="Açık adresinizi giriniz..."></textarea>
                            </div>
                            
                            <div class="pt-4 flex justify-end">
                                <button type="button" disabled class="px-6 py-3 rounded-xl text-sm font-bold text-white bg-gray-400 cursor-not-allowed shadow-sm">
                                    Bilgileri Güncelle (Yakında)
                                </button>
                            </div>
                        </form>
                    </div>
                @endif

                @if($tab === 'favorites')
                    <div class="flex items-center justify-between mb-8">
                        <h1 class="text-3xl font-black text-gray-900">Kayıtlı Tasarımlarım</h1>
                        <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-bold rounded-lg shadow-sm text-white bg-[#911c27] hover:bg-[#6d1416] transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#911c27]">
                            Yeni Tasarım Yap
                        </a>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm flex flex-col items-center justify-center py-20">
                        <div class="text-6xl mb-4 text-gray-200">🎨</div>
                        <h3 class="text-xl font-bold text-gray-900">Henüz kayıtlı bir tasarımınız yok.</h3>
                        <p class="text-gray-500 mt-2">Özel dikim pelüş ayıcık tasarlayıp buraya kaydedebilirsiniz.</p>
                    </div>
                @endif
                
            </div>
        </div>
    </div>
</div>
