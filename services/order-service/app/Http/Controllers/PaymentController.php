<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Services\IyzicoPayment;
use App\Services\OrderSaga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function initialize(Request $r,string $version,Order $order,IyzicoPayment $payment)
    {
        app(\App\Services\OrderAccess::class)->authorize($r->attributes->get('identity'),$order);
        $r->validate(['identity_number'=>'required|digits:11']);
        $locked=DB::transaction(function()use($order){
            $locked=Order::lockForUpdate()->findOrFail($order->id);
            abort_unless($locked->status==='awaiting_payment',409,'Stock reservation not ready');
            abort_if($locked->payment_deadline && $locked->payment_deadline->isPast(),410,'Payment deadline expired; order reconciliation pending');
            if($locked->payment_url)return $locked;
            abort_if($locked->payment_initializing,409,'Payment initialization requires reconciliation before retry');
            abort_unless(config('services.iyzico.callback_url') && config('services.iyzico.api_key') && config('services.iyzico.secret_key'),503,'Payment provider not configured');
            $locked->update(['payment_initializing'=>true]);
            return $locked;
        });
        if($locked->payment_url)return response()->json(['data'=>['payment_url'=>$locked->payment_url]]);
        // Keep the durable guard when the network result is ambiguous; never start a second payment automatically.
        $result=$payment->initialize($locked->load('items'),$r->input('identity_number'),$r->ip());
        abort_unless(($result['status']??'')==='success'&&!empty($result['token'])&&!empty($result['paymentPageUrl']),502,'Payment initialization failed; reconciliation required');
        $locked->update(['payment_token'=>$result['token'],'payment_url'=>$result['paymentPageUrl'],'payment_initializing'=>false]);
        return response()->json(['data'=>['payment_url'=>$locked->payment_url]]);
    }
    public function callback(Request $r,IyzicoPayment $payment,OrderSaga $saga)
    {
        $r->validate(['token'=>'required|string|max:255']);
        $order=Order::where('payment_token',$r->input('token'))->firstOrFail();
        if(in_array($order->status,['completed','shipped','delivered','compensated','confirming','compensating'],true)){
            if(str_contains((string)$r->header('Accept'),'text/html'))return redirect('/?payment_status='.urlencode($order->status).'&order_id='.urlencode($order->id),303);
            return response()->json(['status'=>$order->status]);
        }
        $result=$payment->retrieve($order);
        // Callback fields are never accepted as proof of payment; trust only the provider lookup.
        $success=app(\App\Services\PaymentVerifier::class)->result($order,$result);
        if($success===null){
            if(str_contains((string)$r->header('Accept'),'text/html'))return redirect('/?payment_status=unresolved&order_id='.urlencode($order->id),303);
            abort(503,'Provider result unresolved; reconciliation required');
        }
        $saga->paymentResult($order->id,$success,$result['paymentId']??null);
        $status=$order->fresh()->status;
        if(str_contains((string)$r->header('Accept'),'text/html'))return redirect('/?payment_status='.urlencode($status).'&order_id='.urlencode($order->id),303);
        return response()->json(['status'=>$status]);
    }
}
