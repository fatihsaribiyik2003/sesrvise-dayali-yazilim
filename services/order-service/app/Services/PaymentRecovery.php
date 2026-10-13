<?php
namespace App\Services;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
class PaymentRecovery
{
    public function __construct(private IyzicoPayment $provider,private PaymentVerifier $verifier,private OrderSaga $saga) {}
    public function run(): int
    {
        $orders=Order::where('status','awaiting_payment')->where('payment_deadline','<=',now())
            ->where(fn($q)=>$q->whereNull('reconciled_at')->orWhere('reconciled_at','<=',now()->subMinutes(5)))->limit(50)->get();
        foreach($orders as $order){
            try{$this->recover($order);}catch(\Throwable $e){
                Order::whereKey($order->id)->where('status','awaiting_payment')->update(['reconciled_at'=>now(),'recovery_reason'=>'Provider lookup failed; retry scheduled']);
                Log::warning('Payment reconciliation deferred',['order_id'=>$order->id,'correlation_id'=>$order->correlation_id,'exception'=>get_class($e)]);
            }
        }
        return $orders->count();
    }
    public function recover(Order $order): void
    {
        if(!$order->payment_token){
            DB::transaction(function()use($order){
                $locked=Order::lockForUpdate()->findOrFail($order->id);
                $this->saga->expireUnpaid($locked);
                $locked->update(['reconciled_at'=>now()]);
            },3);return;
        }
        $result=$this->provider->retrieve($order);
        $verified=$this->verifier->result($order,$result);
        if($verified!==null){$this->saga->paymentResult($order->id,$verified,$result['paymentId']??null);return;}
        Order::whereKey($order->id)->where('status','awaiting_payment')->update(['reconciled_at'=>now(),'recovery_reason'=>'Provider result unresolved; manual reconciliation required']);
    }
    public function attachVerifiedToken(Order $order,string $token): void
    {
        $candidate=clone $order;$candidate->payment_token=$token;
        $result=$this->provider->retrieve($candidate);
        $verified=$this->verifier->result($candidate,$result);
        abort_if($verified===null,409,'Provider token does not verify this order');
        DB::transaction(function()use($order,$token,$result,$verified){
            $locked=Order::lockForUpdate()->findOrFail($order->id);
            abort_unless($locked->status==='awaiting_payment',409);
            $locked->update(['payment_token'=>$token,'payment_initializing'=>false]);
            $this->saga->paymentResult($locked->id,$verified,$result['paymentId']??null);
        },3);
    }
}
