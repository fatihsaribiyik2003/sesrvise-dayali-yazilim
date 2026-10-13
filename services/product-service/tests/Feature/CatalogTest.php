<?php
namespace Tests\Feature;
use App\Models\Category;
use App\Models\Product;
use App\Services\StockSaga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;
    private function product(int $stock = 5): Product
    {
        $category = Category::create(['name'=>'Toys','slug'=>'toys']);
        return Product::create(['category_id'=>$category->id,'name'=>'Bear','slug'=>'bear','sku'=>'BEAR','price'=>'100.00','stock'=>$stock]);
    }
    public function test_public_catalog_and_versions(): void
    {
        $this->product();
        $this->getJson('/api/v1/products')->assertOk()->assertJsonPath('data.0.name','Bear');
        $this->getJson('/api/v2/products')->assertOk()->assertJsonPath('api_version','v2');
        $this->getJson('/api/v1/products?per_page=-1')->assertUnprocessable();
        $this->getJson('/api/v1/products?search=')->assertOk();
    }
    public function test_customer_cannot_create_products(): void
    {
        Http::fake(['*'=>Http::response(['data'=>['id'=>1,'roles'=>['customer']]])]);
        $this->withToken('test')->postJson('/api/v1/products',[])->assertForbidden();
        $this->withHeader('Authorization','')->postJson('/api/v1/products',[])->assertUnauthorized();
    }
    public function test_admin_can_create_and_update_product(): void
    {
        $product = $this->product();
        Http::fake(['*'=>Http::response(['data'=>['id'=>1,'roles'=>['admin']]])]);
        $this->withToken('test')->patchJson('/api/v1/products/'.$product->id,['name'=>'New Bear'])
            ->assertOk()->assertJsonPath('data.name','New Bear');
        $this->withToken('test')->postJson('/api/v1/products',['category_id'=>$product->category_id,
            'name'=>'Rabbit','slug'=>'rabbit','sku'=>'RABBIT','price'=>'50.00','stock'=>4])->assertCreated();
    }
    public function test_reservation_and_compensation_are_idempotent(): void
    {
        $product = $this->product(); $orderId = (string) Str::uuid();
        $event = ['id'=>(string) Str::uuid(),'type'=>'order.created','correlation_id'=>'test','data'=>[
            'order_id'=>$orderId,'items'=>[['product_id'=>$product->id,'quantity'=>2]]]];
        $saga = new StockSaga(); $saga->handle($event); $saga->handle($event);
        $this->assertEquals(3,$product->fresh()->stock);
        $event['id']=(string)Str::uuid(); $event['type']='payment.failed';
        $saga->handle($event); $saga->handle($event);
        $this->assertEquals(5,$product->fresh()->stock);
        $this->assertDatabaseHas('stock_reservations',['order_id'=>$orderId,'status'=>'released']);
    }
    public function test_insufficient_stock_does_not_partially_reserve(): void
    {
        $product = $this->product(1);
        (new StockSaga())->handle(['id'=>(string) Str::uuid(),'type'=>'order.created','correlation_id'=>'test',
            'data'=>['order_id'=>(string) Str::uuid(),'items'=>[['product_id'=>$product->id,'quantity'=>2]]]]);
        $this->assertEquals(1,$product->fresh()->stock);
        $this->assertEquals(0,DB::table('stock_reservations')->count());
        $this->assertDatabaseHas('outbox_events',['type'=>'stock.rejected']);
    }
}
