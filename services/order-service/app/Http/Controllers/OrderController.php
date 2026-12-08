<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Services\OrderSaga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function cart(Request $r)
    {
        return response()->json(['data'=>DB::table('cart_items')->where('user_id',$r->attributes->get('identity')['id'])->get()]);
    }
    public function putCart(Request $r)
    {
        $data=$r->validate(['product_id'=>'required|integer|min:1','quantity'=>'required|integer|min:1|max:1000']);
        app(\App\Services\CheckoutService::class)->putCart($r->attributes->get('identity')['id'],$data);
        return $this->cart($r);
    }
    public function deleteCart(Request $r,string $version,int $productId)
    {
        app(\App\Services\CheckoutService::class)->removeCart($r->attributes->get('identity')['id'],$productId);
        return response()->noContent();
    }
    public function store(Request $r,\App\Services\CheckoutService $checkout)
    {
        $shipping=$r->validate(['name'=>'required|string|max:255','email'=>'required|email|max:255',
            'phone'=>'required|string|max:20','address'=>'required|string|max:2000','city'=>'required|string|max:100']);
        $key=$r->header('X-Idempotency-Key','');
        abort_unless(preg_match('/^[A-Za-z0-9_-]{8,128}$/D',$key),422,'X-Idempotency-Key required');
        $userId=$r->attributes->get('identity')['id'];
        $result=$checkout->create($userId,$shipping,$key,$r->header('X-Correlation-ID'));
        return response()->json(['data'=>$result['order']],$result['created']?201:200);
    }
    public function index(Request $r)
    {
        $r->validate(['per_page'=>'sometimes|integer|min:1|max:100']);$identity=$r->attributes->get('identity');
        return response()->json(Order::with('items')->when(!in_array('admin',$identity['roles'],true) && !in_array('superAdmin',$identity['roles'],true),fn($q)=>$q->where('user_id',$identity['id']))->latest()->paginate($r->integer('per_page',15)));
    }
    public function show(Request $r,string $version,Order $order)
    {
        $this->authorizeOrder($r,$order);
        return response()->json(['data'=>$order->load('items'),'transitions'=>DB::table('saga_transitions')->where('order_id',$order->id)->orderBy('id')->get()]);
    }
    public function authorizeOrder(Request $r,Order $order): void
    {
        app(\App\Services\OrderAccess::class)->authorize($r->attributes->get('identity'),$order);
    }
    public function updateStatus(Request $r,string $version,Order $order,OrderSaga $saga)
    {
        $data=$r->validate(['status'=>'required|in:shipped,delivered']);
        DB::transaction(function()use($order,$data,$saga){
            $locked=Order::lockForUpdate()->findOrFail($order->id);
            if($locked->status===$data['status'])return;
            $expected=$data['status']==='shipped'?'completed':'shipped';
            abort_unless($locked->status===$expected,409,'Invalid fulfillment transition');
            $saga->transition($locked,$data['status']);
        });
        return response()->json(['data'=>$order->fresh('items')]);
    }
    public function cancel(Request $r,string $version,Order $order,OrderSaga $saga)
    {
        $this->authorizeOrder($r,$order);$saga->cancel($order->id);
        return response()->json(['data'=>$order->fresh('items')]);
    }
}
