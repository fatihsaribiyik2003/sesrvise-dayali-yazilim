<?php
namespace Tests\Feature;
use App\Models\Order;
use App\Services\OrderSaga;
use App\Services\PaymentRecovery;
use App\Services\IyzicoPayment;
use App\Services\PaymentVerifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;
class RecoveryTest extends TestCase
{
    use RefreshDatabase;
    private function order(array $extra=[]): Order
    {
        return Order::create($extra+['id'=>(string)Str::uuid(),'user_id'=>1,'status'=>'awaiting_payment','payment_deadline'=>now()->subMinute(),
            'idempotency_key'=>(string)Str::uuid(),'request_hash'=>str_repeat('a',64),'total_amount'=>'12.34','correlation_id'=>'test-recovery',
            'shipping'=>['name'=>'Customer','email'=>'customer@example.test']]);
    }
    public function test_unattempted_expired_order_requests_compensation_once(): void
    {
        $order=$this->order();$recovery=app(PaymentRecovery::class);$recovery->run();$recovery->run();
        $this->assertEquals('compensating',$order->fresh()->status);
        $this->assertEquals(1,DB::table('outbox_events')->where('type','payment.failed')->count());
    }
    public function test_unknown_initialization_preserves_stock_and_marks_review(): void
    {
        $order=$this->order(['payment_initializing'=>true]);app(PaymentRecovery::class)->run();
        $this->assertEquals('awaiting_payment',$order->fresh()->status);
        $this->assertNotNull($order->fresh()->recovery_reason);
        $this->assertEquals(0,DB::table('outbox_events')->count());
    }
    public function test_verified_failed_payment_requests_release(): void
    {
        $order=$this->order(['payment_token'=>'provider-token']);
        $provider=$this->mock(IyzicoPayment::class);
        $provider->shouldReceive('retrieve')->once()->andReturn(['status'=>'success','paymentStatus'=>'FAILURE','conversationId'=>$order->id,'basketId'=>$order->id]);
        app(PaymentRecovery::class)->run();$this->assertEquals('compensating',$order->fresh()->status);
    }
    public function test_mismatched_provider_result_never_releases_or_confirms(): void
    {
        $order=$this->order(['payment_token'=>'provider-token']);
        $provider=$this->mock(IyzicoPayment::class);
        $provider->shouldReceive('retrieve')->once()->andReturn(['status'=>'success','paymentStatus'=>'FAILURE','conversationId'=>'other','basketId'=>'other']);
        app(PaymentRecovery::class)->run();$this->assertEquals('awaiting_payment',$order->fresh()->status);
        $this->assertEquals(0,DB::table('outbox_events')->count());
    }
    public function test_checkout_rejects_101_items_before_any_price_http_call(): void
    {
        Http::fake(['*/api/internal/validate'=>Http::response(['data'=>['id'=>1,'roles'=>['customer']]])]);
        $rows=[];for($i=1;$i<=101;$i++)$rows[]=['user_id'=>1,'product_id'=>$i,'quantity'=>1,'created_at'=>now(),'updated_at'=>now()];
        DB::table('cart_items')->insert($rows);
        $this->withToken('test')->withHeader('X-Idempotency-Key','checkout-limit')->postJson('/api/v1/checkout',[
            'name'=>'Customer','email'=>'customer@example.test','phone'=>'5551234567','city'=>'Istanbul','address'=>'Test address'])->assertUnprocessable();
        $this->assertEquals(0,Order::count());
        Http::assertNotSent(fn($request)=>str_contains($request->url(),'/api/internal/v1/prices'));
    }
    public function test_cart_snapshot_change_during_price_lookup_is_rejected(): void
    {
        DB::table('cart_items')->insert(['user_id'=>1,'product_id'=>1,'quantity'=>1,'created_at'=>now(),'updated_at'=>now()]);
        Http::fake(['*/api/internal/validate'=>Http::response(['data'=>['id'=>1,'roles'=>['customer']]]),
            '*/api/internal/v1/prices*'=>function(){DB::table('cart_items')->where('user_id',1)->update(['quantity'=>2]);return Http::response(['data'=>[['id'=>1,'name'=>'Bear','price'=>'12.34']]]);}]);
        $this->withToken('test')->withHeader('X-Idempotency-Key','checkout-race')->postJson('/api/v1/checkout',[
            'name'=>'Customer','email'=>'customer@example.test','phone'=>'5551234567','city'=>'Istanbul','address'=>'Test address'])->assertConflict();
        $this->assertEquals(0,Order::count());
    }
    public function test_full_cart_uses_one_authoritative_batch_quote_with_correlation(): void
    {
        config(['services.internal.token'=>'batch-test-key']);$rows=[];$products=[];
        for($id=1;$id<=100;$id++){
            $rows[]=['user_id'=>1,'product_id'=>$id,'quantity'=>1,'created_at'=>now(),'updated_at'=>now()];
            $products[]=['id'=>$id,'name'=>'Bear '.$id,'price'=>'12.34','discount_price'=>$id===1?'10.00':null];
        }
        DB::table('cart_items')->insert($rows);
        Http::fake(['*/api/internal/validate'=>Http::response(['data'=>['id'=>1,'roles'=>['customer']]]),
            '*/api/internal/v1/prices'=>Http::response(['data'=>$products])]);
        $this->withToken('test')->withHeader('X-Correlation-ID','batch-correlation')->withHeader('X-Idempotency-Key','batch-checkout')
            ->postJson('/api/v1/checkout',['name'=>'Customer','email'=>'customer@example.test','phone'=>'5551234567','city'=>'Istanbul','address'=>'Test address'])
            ->assertCreated()->assertJsonPath('data.total_amount','1231.66')->assertJsonCount(100,'data.items');
        Http::assertSentCount(2); // One identity validation and one quote, even for 100 products.
        Http::assertSent(fn($request)=>str_ends_with($request->url(),'/api/internal/v1/prices')
            && count($request['product_ids'])===100 && $request->hasHeader('X-Service-Key','batch-test-key')
            && $request->hasHeader('X-Correlation-ID','batch-correlation'));
    }
}
