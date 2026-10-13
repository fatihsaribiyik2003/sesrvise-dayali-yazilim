<?php
namespace Tests\Feature;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class InternalPricesTest extends TestCase
{
    use RefreshDatabase;
    private function product(): Product
    {
        $category=Category::create(['name'=>'Toys','slug'=>'toys']);
        return Product::create(['category_id'=>$category->id,'name'=>'Bear','slug'=>'bear','sku'=>'BEAR',
            'price'=>'200.00','discount_price'=>'190.00','stock'=>10,'is_active'=>true]);
    }
    public function test_prices_require_service_identity_and_reject_unavailable_products(): void
    {
        config(['services.internal.token'=>'test-internal-key']);$product=$this->product();
        $this->postJson('/api/internal/v1/prices',['product_ids'=>[$product->id]])->assertUnauthorized();
        $this->withHeader('X-Service-Key','test-internal-key')->postJson('/api/internal/v1/prices',['product_ids'=>[$product->id,999]])->assertUnprocessable();
        $product->update(['is_active'=>false]);
        $this->postJson('/api/internal/v1/prices',['product_ids'=>[$product->id]])->assertUnprocessable();
    }
    public function test_batch_quote_preserves_authoritative_regular_and_discount_prices(): void
    {
        config(['services.internal.token'=>'test-internal-key']);$product=$this->product();
        $this->withHeader('X-Service-Key','test-internal-key')->postJson('/api/internal/v1/prices',['product_ids'=>[$product->id]])
            ->assertOk()->assertJsonCount(1,'data')->assertJsonPath('data.0.price','200.00')
            ->assertJsonPath('data.0.discount_price','190.00');
    }
}
