<?php
namespace App\Services;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderSaga
{
    public function emit(Order $order, string $type, array $extra = []): void
    {
        $id=(string)Str::uuid();
        $data=['order_id'=>$order->id]+$extra;
        DB::table('outbox_events')->insert(['id'=>$id,'type'=>$type,'correlation_id'=>$order->correlation_id,
            'payload'=>json_encode(['id'=>$id,'type'=>$type,'schema_version'=>1,'occurred_at'=>now()->toIso8601String(),
                'correlation_id'=>$order->correlation_id,'data'=>$data],JSON_THROW_ON_ERROR),'created_at'=>now(),'updated_at'=>now()]);
    }
    public function transition(Order $order,string $to,?string $eventId = null): void
    {
        DB::table('saga_transitions')->insert(['order_id'=>$order->id,'from_state'=>$order->status,'to_state'=>$to,
            'event_id'=>$eventId,'created_at'=>now(),'updated_at'=>now()]);
        $order->update(['status'=>$to]);
    }
    public function handle(array $event): void
    {
        validator($event,['id'=>'required|uuid','type'=>'required|in:stock.reserved,stock.rejected,stock.confirmed,stock.released,stock.expiry_requested',
            'data.order_id'=>'required|uuid'])->validate();
        DB::transaction(function()use($event){
            if(!DB::table('processed_events')->insertOrIgnore(['id'=>$event['id'],'created_at'=>now(),'updated_at'=>now()]))return;
            $order=Order::lockForUpdate()->findOrFail($event['data']['order_id']);
            if ($event['type']==='stock.expiry_requested') {
                $this->expireUnpaid($order);
                return;
            }
            $transitions=['stock.reserved'=>['pending','awaiting_payment'],'stock.rejected'=>['pending','rejected'],
                'stock.confirmed'=>['confirming','completed'],'stock.released'=>['compensating','compensated']];
            [$from,$to]=$transitions[$event['type']];
            if($order->status===$to)return;
            abort_unless($order->status===$from,409,'Unexpected saga state');
            $this->transition($order,$to,$event['id']);
            if ($to==='awaiting_payment') $order->update(['payment_deadline'=>now()->addMinutes(30)]);
            if($to==='completed')$this->emit($order,'order.completed',['email'=>$order->shipping['email'],'name'=>$order->shipping['name'],'total_amount'=>$order->total_amount]);
        });
    }
    public function paymentResult(string $orderId,bool $success,?string $paymentId = null): void
    {
        DB::transaction(function()use($orderId,$success,$paymentId){
            $order=Order::lockForUpdate()->findOrFail($orderId);
            if(in_array($order->status,['confirming','completed','shipped','delivered','compensating','compensated'],true))return;
            abort_unless($order->status==='awaiting_payment',409,'Order not ready for payment');
            $order->update(['payment_id'=>$paymentId,'reconciled_at'=>now(),'recovery_reason'=>null]);
            $this->transition($order,$success?'confirming':'compensating');
            $this->emit($order,$success?'payment.completed':'payment.failed');
        });
    }
    public function expireUnpaid(Order $order): void
    {
        if($order->status!=='awaiting_payment')return;
        if($order->payment_token || $order->payment_initializing){
            $order->update(['recovery_reason'=>'Provider reconciliation required']);return;
        }
        $this->transition($order,'compensating');
        $this->emit($order,'payment.failed',['reason'=>'reservation_expired_without_payment_attempt']);
    }
    public function cancel(string $id): void
    {
        DB::transaction(function()use($id){
            $order=Order::lockForUpdate()->findOrFail($id);
            if(in_array($order->status,['compensating','compensated','rejected'],true))return;
            abort_unless($order->status==='awaiting_payment' && !$order->payment_token && !$order->payment_initializing,409,'Payment must be reconciled before cancellation');
            $this->expireUnpaid($order);
        },3);
    }
}
