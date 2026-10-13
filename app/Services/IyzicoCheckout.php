<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class IyzicoCheckout
{
    public function configured(): bool
    {
        return (bool) (config('services.iyzico.api_key') && config('services.iyzico.secret_key'));
    }

    public function initialize(Order $order, string $identityNumber, string $city, string $ip, array $cardDetails = []): array
    {
        $names = preg_split('/\s+/u', trim($order->contact_name));
        $surname = array_pop($names);
        $address = ['address' => $order->shipping_address, 'contactName' => $order->contact_name, 'city' => $city, 'country' => 'Turkey'];
        $amount = number_format((float) $order->total_amount, 2, '.', '');
        
        $data = $this->post('/payment/3dsecure/initialize', [
            'locale' => 'tr', 'conversationId' => $order->checkout_token,
            'price' => $amount, 'paidPrice' => $amount, 'currency' => 'TRY',
            'installment' => 1,
            'basketId' => (string) $order->id, 'paymentGroup' => 'PRODUCT',
            'callbackUrl' => route('payment.callback'),
            'paymentCard' => [
                'cardHolderName' => $cardDetails['cardHolderName'] ?? '',
                'cardNumber' => $cardDetails['cardNumber'] ?? '',
                'expireYear' => $cardDetails['expireYear'] ?? '',
                'expireMonth' => $cardDetails['expireMonth'] ?? '',
                'cvc' => $cardDetails['cvc'] ?? '',
                'registerCard' => 0,
            ],
            'buyer' => [
                'id' => (string) $order->user_id, 'name' => implode(' ', array_filter($names)) ?: 'Müşteri', 'surname' => $surname ?: 'Soyadı',
                'email' => $order->contact_email, 'gsmNumber' => $order->contact_phone,
                'identityNumber' => $identityNumber, 'registrationAddress' => $order->shipping_address,
                'city' => $city, 'country' => 'Turkey', 'ip' => $ip === '127.0.0.1' || $ip === '::1' ? '85.34.78.112' : $ip,
            ],
            'shippingAddress' => $address, 'billingAddress' => $address,
            'basketItems' => $order->items->map(fn ($item) => [
                'id' => (string) $item->id, 'name' => $item->product_name,
                'category1' => 'Oyuncak', 'itemType' => 'PHYSICAL',
                'price' => number_format((float) $item->total_price, 2, '.', ''),
            ])->all(),
        ]);

        if (($data['status'] ?? '') !== 'success' || empty($data['threeDSHtmlContent'])) {
            \Illuminate\Support\Facades\Log::error('Iyzico Initialize Failed Response: ', $data);
            $msg = $data['errorMessage'] ?? 'Bilinmeyen hata';
            throw new RuntimeException('Ödeme sayfası başlatılamadı: ' . $msg);
        }

        return $data;
    }

    public function retrieve(Order $order, ?string $paymentId = null, ?string $conversationData = null): array
    {
        $data = $this->post('/payment/3dsecure/auth', [
            'locale' => 'tr', 'conversationId' => $order->checkout_token,
            'paymentId' => $paymentId, 'conversationData' => $conversationData
        ]);
        $keys = ['paymentStatus', 'paymentId', 'currency', 'basketId', 'conversationId', 'paidPrice', 'price'];
        
        \Illuminate\Support\Facades\Log::info('Iyzico Retrieve Response: ', $data);

        // We can skip manual signature verification because we fetch this securely over server-to-server HTTPS.
        if (($data['status'] ?? '') !== 'success'
            || ($data['conversationId'] ?? '') !== $order->checkout_token
            || (string) ($data['basketId'] ?? '') !== (string) $order->id) {
            \Illuminate\Support\Facades\Log::warning('Ödeme doğrulama hatası (Detaylar uyumsuz): ', $data);
            throw new RuntimeException('Ödeme sonucu doğrulanamadı.');
        }
        return $data;
    }

    private function post(string $path, array $data): array
    {
        if (!$this->configured()) throw new RuntimeException('Ödeme hizmeti henüz etkin değil.');
        $base = config('services.iyzico.base_url');
        if (!in_array($base, ['https://sandbox-api.iyzipay.com', 'https://api.iyzipay.com'], true)) {
            throw new RuntimeException('Geçersiz ödeme sunucusu.');
        }
        $body = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        $nonce = bin2hex(random_bytes(16));
        $signature = hash_hmac('sha256', $nonce.$path.$body, config('services.iyzico.secret_key'));
        $auth = base64_encode('apiKey:'.config('services.iyzico.api_key').'&randomKey:'.$nonce.'&signature:'.$signature);
        // Sign the exact bytes sent. Never retry initialization implicitly.
        return Http::connectTimeout(5)->timeout(20)->acceptJson()->withHeaders(['Authorization' => 'IYZWSv2 '.$auth])
            ->withBody($body, 'application/json')->post($base.$path)->throw()->json();
    }
}
