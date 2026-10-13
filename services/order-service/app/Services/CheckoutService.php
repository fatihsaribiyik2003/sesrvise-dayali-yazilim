<?php
namespace App\Services;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class CheckoutService
{
    public function __construct(private OrderSaga $saga) {}
    public function putCart(int $userId,array $data): void
    {
        $this->product($data['product_id']);
        DB::transaction(function () use ($userId,$data) {
            $this->lockCart($userId);
            $query=DB::table('cart_items')->where('user_id',$userId);
            abort_if(!$query->where('product_id',$data['product_id'])->exists() && DB::table('cart_items')->where('user_id',$userId)->count()>=100,422,'Cart supports at most 100 products');
            DB::table('cart_items')->updateOrInsert(['user_id'=>$userId,'product_id'=>$data['product_id']],
                ['quantity'=>$data['quantity'],'created_at'=>now(),'updated_at'=>now()]);
            DB::table('carts')->where('user_id',$userId)->increment('version');
        },3);
    }
    public function removeCart(int $userId,int $productId): void
    {
        DB::transaction(function () use ($userId,$productId) {
            $this->lockCart($userId);
            DB::table('cart_items')->where('user_id',$userId)->where('product_id',$productId)->delete();
            DB::table('carts')->where('user_id',$userId)->increment('version');
        },3);
    }
    public function product(int $id): array
    {
        return $this->prices([$id])[$id];
    }
    private function prices(array $ids): array
    {
        try {
            $response=Http::acceptJson()->withHeaders(['X-Correlation-ID'=>request()->header('X-Correlation-ID'),
                'X-Service-Key'=>config('services.internal.token')])->timeout(5)
                ->post(rtrim(config('services.product.url'),'/').'/api/internal/v1/prices',['product_ids'=>$ids]);
        } catch (\Illuminate\Http\Client\ConnectionException $exception) {
            abort(503,'Product service unavailable');
        }
        if(in_array($response->status(),[404,422],true))abort(422,'Product unavailable');
        abort_unless($response->successful(),503,'Product service unavailable');
        $data=$response->json('data');
        abort_unless(is_array($data) && count($data)===count($ids),503,'Invalid price response');
        $prices=collect($data)->keyBy('id')->all();
        foreach($ids as $id)abort_unless(isset($prices[$id]['name'],$prices[$id]['price']),503,'Invalid price response');
        return $prices;
    }
    public function create(int $userId,array $shipping,string $key,?string $correlationId): array
    {
        $saga=$this->saga;
        $hash=hash('sha256',json_encode($shipping,JSON_THROW_ON_ERROR));
        $existing=Order::where('user_id',$userId)->where('idempotency_key',$key)->first();
        if($existing){abort_unless(hash_equals($existing->request_hash,$hash),409,'Idempotency key reused with different request');return ['order'=>$existing->load('items'),'created'=>false];}
        $cart=DB::table('cart_items')->where('user_id',$userId)->orderBy('product_id')->get();
        abort_if($cart->isEmpty(),422,'Cart empty');
        abort_if($cart->count()>100,422,'Cart supports at most 100 products');
        $snapshot=$cart->map(fn ($item)=>[$item->product_id,$item->quantity])->all();
        $prices=$this->prices($cart->pluck('product_id')->all());
        $items=[];$total=0;
        foreach($cart as $item){
            $product=$prices[$item->product_id];
            [$whole,$fraction]=array_pad(explode('.',(string)($product['discount_price']??$product['price'])),2,'00');
            $cents=(int)$whole*100+(int)str_pad($fraction,2,'0');
            $line=$cents*$item->quantity;$total+=$line;
            $items[]=['product_id'=>$item->product_id,'product_name'=>$product['name'],'quantity'=>$item->quantity,
                'unit_price'=>sprintf('%d.%02d',intdiv($cents,100),$cents%100),'total_price'=>sprintf('%d.%02d',intdiv($line,100),$line%100)];
        }
        abort_if($total>999999999999,422,'Order total exceeds limit');
        try {
            $order=DB::transaction(function()use($correlationId,$userId,$key,$hash,$shipping,$items,$total,$saga,$snapshot){
                $this->lockCart($userId);
                $existing=Order::where('user_id',$userId)->where('idempotency_key',$key)->first();
                if($existing){abort_unless(hash_equals($existing->request_hash,$hash),409,'Conflicting request');return $existing;}
                $current=DB::table('cart_items')->where('user_id',$userId)->orderBy('product_id')->get()->map(fn($item)=>[$item->product_id,$item->quantity])->all();
                abort_unless($current===$snapshot,409,'Cart changed during checkout; retry with the current cart');
                $order=Order::create(['id'=>(string)Str::uuid(),'user_id'=>$userId,'status'=>'pending','idempotency_key'=>$key,
                    'request_hash'=>$hash,'shipping'=>$shipping,'correlation_id'=>$correlationId,
                    'total_amount'=>sprintf('%d.%02d',intdiv($total,100),$total%100)]);
                $order->items()->createMany($items);
                $saga->emit($order,'order.created',['items'=>array_map(fn($item)=>['product_id'=>$item['product_id'],'quantity'=>$item['quantity']],$items)]);
                foreach ($items as $item) {
                    DB::table('cart_items')->where('user_id',$userId)->where('product_id',$item['product_id'])
                        ->where('quantity',$item['quantity'])->delete();
                }
                DB::table('carts')->where('user_id',$userId)->increment('version');
                return $order;
            },3);
        } catch(\Illuminate\Database\UniqueConstraintViolationException $exception){
            $order=Order::where('user_id',$userId)->where('idempotency_key',$key)->firstOrFail();
            abort_unless(hash_equals($order->request_hash,$hash),409,'Conflicting request');
        }
        return ['order'=>$order->load('items'),'created'=>true];
    }
    public function lockCart(int $userId): void
    {
        DB::table('carts')->insertOrIgnore(['user_id'=>$userId,'version'=>0,'created_at'=>now(),'updated_at'=>now()]);
        DB::table('carts')->where('user_id',$userId)->lockForUpdate()->first();
    }
}
