<?php
namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StockSaga
{
    public function handle(array $event): void
    {
        validator($event, ['id'=>'required|uuid','type'=>'required|in:order.created,payment.completed,payment.failed',
            'correlation_id'=>'required|string|max:64','data.order_id'=>'required|uuid'])->validate();
        if ($event['type'] === 'order.created') {
            validator($event, ['data.items'=>'required|array|min:1|max:100','data.items.*.product_id'=>'required|integer|distinct',
                'data.items.*.quantity'=>'required|integer|min:1|max:1000'])->validate();
        }
        DB::transaction(function () use ($event) {
            if (!DB::table('processed_events')->insertOrIgnore(['id'=>$event['id'],'created_at'=>now(),'updated_at'=>now()])) return;
            $orderId = $event['data']['order_id'];
            if ($event['type'] === 'order.created') {
                $items = collect($event['data']['items'])->sortBy('product_id')->values();
                $products = Product::whereIn('id',$items->pluck('product_id'))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                $reservations = DB::table('stock_reservations')->where('order_id',$orderId)->lockForUpdate()->get();
                if ($reservations->isNotEmpty()) return;
                foreach ($items as $item) {
                    $product = $products->get($item['product_id']);
                    if (!$product || !$product->is_active || $product->stock < $item['quantity']) {
                        $this->emit('stock.rejected',$orderId,$event['correlation_id']); return;
                    }
                }
                foreach ($items as $item) {
                    $products[$item['product_id']]->decrement('stock',$item['quantity']);
                    DB::table('stock_reservations')->insert(['order_id'=>$orderId,'product_id'=>$item['product_id'],
                        'quantity'=>$item['quantity'],'status'=>'reserved','expires_at'=>now()->addMinutes(35),'created_at'=>now(),'updated_at'=>now()]);
                }
                $this->emit('stock.reserved',$orderId,$event['correlation_id']);
            } else {
                $reservations = DB::table('stock_reservations')->where('order_id',$orderId)->orderBy('product_id')->lockForUpdate()->get();
                if ($reservations->isEmpty()) throw new \RuntimeException('Reservation not available yet');
                $target = $event['type'] === 'payment.completed' ? 'confirmed' : 'released';
                foreach ($reservations as $reservation) {
                    if ($reservation->status === $target) continue;
                    if ($reservation->status !== 'reserved') throw ValidationException::withMessages(['status'=>'Conflicting payment result']);
                    if ($target === 'released') Product::withTrashed()->whereKey($reservation->product_id)->increment('stock',$reservation->quantity);
                    DB::table('stock_reservations')->where('id',$reservation->id)->update(['status'=>$target,'updated_at'=>now()]);
                }
                $this->emit($target === 'confirmed' ? 'stock.confirmed' : 'stock.released',$orderId,$event['correlation_id']);
            }
        },3);
    }
    public function requestExpiredReconciliation(): int
    {
        $ids=DB::table('stock_reservations')->where('status','reserved')->where('expires_at','<=',now())->distinct()->pluck('order_id');
        foreach($ids as $id){
            DB::transaction(function()use($id){
                $rows=DB::table('stock_reservations')->where('order_id',$id)->where('status','reserved')->where('expires_at','<=',now())->lockForUpdate()->get();
                if($rows->isEmpty())return;
                $this->emit('stock.expiry_requested',$id,'recovery-'.str_replace('-','',$id));
                DB::table('stock_reservations')->whereIn('id',$rows->pluck('id'))->update(['expires_at'=>now()->addMinutes(10)]);
            },3);
        }
        return $ids->count();
    }
    private function emit(string $type, string $orderId, string $correlationId): void
    {
        $id = (string) Str::uuid();
        DB::table('outbox_events')->insert(['id'=>$id,'type'=>$type,'payload'=>json_encode([
            'id'=>$id,'type'=>$type,'schema_version'=>1,'correlation_id'=>$correlationId,
            'occurred_at'=>now()->toIso8601String(),'data'=>['order_id'=>$orderId],
        ],JSON_THROW_ON_ERROR),'correlation_id'=>$correlationId,'created_at'=>now(),'updated_at'=>now()]);
    }
}
