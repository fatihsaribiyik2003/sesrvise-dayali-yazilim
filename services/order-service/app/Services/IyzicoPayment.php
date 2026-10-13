<?php
namespace App\Services;
use App\Models\Order;
use Illuminate\Support\Facades\Http;

class IyzicoPayment
{
    public function initialize(Order $order,string $identityNumber,string $ip): array
    {
        $shipping=$order->shipping;
        $names=preg_split('/\s+/u',trim($shipping['name']));$surname=array_pop($names);
        $address=['address'=>$shipping['address'],'contactName'=>$shipping['name'],'city'=>$shipping['city'],'country'=>'Turkey'];
        return $this->post('/payment/iyzipos/checkoutform/initialize/auth/ecom',[
            'locale'=>'tr','conversationId'=>$order->id,'basketId'=>$order->id,'price'=>$order->total_amount,
            'paidPrice'=>$order->total_amount,'currency'=>'TRY','paymentGroup'=>'PRODUCT','forceThreeDS'=>true,
            'callbackUrl'=>config('services.iyzico.callback_url'),'enabledInstallments'=>[1],
            'buyer'=>['id'=>(string)$order->user_id,'name'=>implode(' ',$names)?:$surname,'surname'=>$surname,
                'email'=>$shipping['email'],'gsmNumber'=>$shipping['phone'],'identityNumber'=>$identityNumber,
                'registrationAddress'=>$shipping['address'],'city'=>$shipping['city'],'country'=>'Turkey','ip'=>$ip],
            'shippingAddress'=>$address,'billingAddress'=>$address,'basketItems'=>$order->items->map(fn($item)=>[
                'id'=>(string)$item->id,'name'=>$item->product_name,'category1'=>'Toys','itemType'=>'PHYSICAL','price'=>$item->total_price])->all(),
        ]);
    }
    public function retrieve(Order $order): array
    {
        return $this->post('/payment/iyzipos/checkoutform/auth/ecom/detail',[
            'locale'=>'tr','conversationId'=>$order->id,'token'=>$order->payment_token,
        ]);
    }
    private function post(string $path,array $data): array
    {
        $base=config('services.iyzico.base_url');$secret=config('services.iyzico.secret_key');$apiKey=config('services.iyzico.api_key');
        abort_unless($apiKey && $secret,503,'Payment provider not configured');
        abort_unless(in_array($base,['https://sandbox-api.iyzipay.com','https://api.iyzipay.com'],true),503,'Invalid provider');
        $body=json_encode($data,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);$nonce=bin2hex(random_bytes(16));
        $signature=hash_hmac('sha256',$nonce.$path.$body,$secret);
        $auth=base64_encode('apiKey:'.$apiKey.'&randomKey:'.$nonce.'&signature:'.$signature);
        try {
            $response=Http::connectTimeout(5)->timeout(20)->acceptJson()->withHeaders(['Authorization'=>'IYZWSv2 '.$auth])
                ->withBody($body,'application/json')->post($base.$path);
        } catch (\Illuminate\Http\Client\ConnectionException $exception) {
            abort(503,'Payment provider unavailable; reconciliation required');
        }
        abort_unless($response->successful(),503,'Payment provider unavailable');return $response->json();
    }
}
