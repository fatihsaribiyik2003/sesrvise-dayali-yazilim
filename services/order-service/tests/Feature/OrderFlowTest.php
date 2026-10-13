<?php
namespace Tests\Feature;
use App\Models\Order;
use App\Services\OrderSaga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;
    private int $identityId = 1;
    protected function setUp(): void
    {
        parent::setUp();
        Http::fake(['*/api/internal/validate'=>fn()=>Http::response(['data'=>['id'=>$this->identityId,'roles'=>['customer']]]),
            '*/api/internal/v1/prices'=>Http::response(['data'=>[['id'=>1,'name'=>'Bear','price'=>'12.34','stock'=>5]]])]);
    }
    private function checkout(): Order
    {
        $this->withToken('test')->putJson('/api/v1/cart',['product_id'=>1,'quantity'=>2])->assertOk();
        $response=$this->withToken('test')->withHeader('X-Idempotency-Key','test-key-123')->postJson('/api/v1/checkout',[
            'name'=>'Customer','email'=>'customer@example.com','phone'=>'5551234567','city'=>'Istanbul','address'=>'Test street',
            'total_amount'=>'0.01',
        ])->assertCreated()->assertJsonPath('data.total_amount','24.68');
        return Order::findOrFail($response->json('data.id'));
    }
    private function event(Order $order,string $type): array
    {
        return ['id'=>(string)Str::uuid(),'type'=>$type,'schema_version'=>1,'data'=>['order_id'=>$order->id]];
    }
    public function test_server_price_and_outbox_are_saved_atomically(): void
    {
        $order=$this->checkout();
        $this->assertDatabaseHas('outbox_events',['type'=>'order.created']);
        $this->assertDatabaseHas('order_items',['order_id'=>$order->id,'unit_price'=>'12.34','quantity'=>2]);
        $this->assertEquals(0,DB::table('cart_items')->count());
    }
    public function test_checkout_idempotency_and_conflicts(): void
    {
        $order=$this->checkout();
        $body=['name'=>'Customer','email'=>'customer@example.com','phone'=>'5551234567','city'=>'Istanbul','address'=>'Test street'];
        $this->withToken('test')->withHeader('X-Idempotency-Key','test-key-123')->postJson('/api/v1/checkout',$body)
            ->assertOk()->assertJsonPath('data.id',$order->id);
        $body['address']='Different';
        $this->withToken('test')->postJson('/api/v1/checkout',$body)->assertConflict();
        $this->assertEquals(1,Order::count());
    }
    public function test_saga_success_waits_for_stock_confirmation(): void
    {
        $order=$this->checkout();$saga=new OrderSaga();$event=$this->event($order,'stock.reserved');
        $saga->handle($event);$saga->handle($event);
        $this->assertEquals('awaiting_payment',$order->fresh()->status);
        $saga->paymentResult($order->id,true,'payment-123');
        $this->assertEquals('confirming',$order->fresh()->status);
        $event=$this->event($order,'stock.confirmed');$saga->handle($event);$saga->handle($event);
        $this->assertEquals('completed',$order->fresh()->status);
        $this->assertEquals(1,DB::table('outbox_events')->where('type','order.completed')->count());
    }
    public function test_saga_failure_waits_for_stock_release(): void
    {
        $order=$this->checkout();$saga=new OrderSaga();$saga->handle($this->event($order,'stock.reserved'));
        $saga->paymentResult($order->id,false);$this->assertEquals('compensating',$order->fresh()->status);
        $saga->handle($this->event($order,'stock.released'));$this->assertEquals('compensated',$order->fresh()->status);
        $this->assertEquals(0,DB::table('outbox_events')->where('type','order.completed')->count());
    }
    public function test_other_customer_cannot_read_order(): void
    {
        $order=$this->checkout();$this->identityId=2;
        $this->withToken('other')->getJson('/api/v1/orders/'.$order->id)->assertForbidden();
    }
    public function test_forged_callback_does_not_change_order(): void
    {
        $order=$this->checkout();
        $this->postJson('/api/payment/callback',['token'=>'forged'])->assertNotFound();
        $this->assertEquals('pending',$order->fresh()->status);
    }
    public function test_callback_amount_mismatch_never_confirms_payment(): void
    {
        $order=$this->checkout();(new OrderSaga())->handle($this->event($order,'stock.reserved'));
        $order->update(['payment_token'=>'provider-token']);
        config(['services.iyzico.api_key'=>'test','services.iyzico.secret_key'=>'test']);
        Http::fake(['https://sandbox-api.iyzipay.com/*'=>Http::response(['status'=>'success','paymentStatus'=>'SUCCESS',
            'conversationId'=>$order->id,'basketId'=>$order->id,'currency'=>'TRY','price'=>'0.01','paidPrice'=>'0.01',
            'fraudStatus'=>1,'paymentId'=>'provider-id'])]);
        $this->postJson('/api/payment/callback',['token'=>'provider-token'])->assertStatus(503);
        $this->assertEquals('awaiting_payment',$order->fresh()->status);
        $this->assertEquals(0,DB::table('outbox_events')->where('type','payment.completed')->count());
    }
    public function test_ambiguous_initialization_blocks_second_payment_attempt(): void
    {
        $order=$this->checkout();(new OrderSaga())->handle($this->event($order,'stock.reserved'));
        config(['services.iyzico.api_key'=>'test','services.iyzico.secret_key'=>'test','services.iyzico.callback_url'=>'https://example.test/callback']);
        Http::fake(['https://sandbox-api.iyzipay.com/*'=>fn()=>throw new \Illuminate\Http\Client\ConnectionException('Timeout')]);
        $this->withToken('test')->postJson('/api/v1/orders/'.$order->id.'/payment',['identity_number'=>'11111111111'])->assertStatus(503);
        $this->assertTrue((bool)$order->fresh()->payment_initializing);
        $this->withToken('test')->postJson('/api/v1/orders/'.$order->id.'/payment',['identity_number'=>'11111111111'])->assertConflict();
    }
}
