<?php
namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Services\Cart;
use Livewire\Volt\Volt;
use Tests\CheckoutTestCase;

class CheckoutFeatureTest extends CheckoutTestCase
{
    public function test_authenticated_checkout_creates_pending_order_with_current_prices(): void
    {
        $this->fakeCheckoutGateway();
        $user = User::factory()->create(['name' => 'Test Kullanıcı', 'phone' => '05554443322']);
        $product = Product::factory()->create(['price' => 100, 'stock' => 10, 'is_active' => true]);
        app(Cart::class)->add($product->id, 2);
        Volt::actingAs($user)->test('frontend.home.payment')
            ->set('shippingAddress', 'Test Address 12345')->set('city', 'İstanbul')
            ->set('identityNumber', '11111111111')->call('checkout')
            ->assertHasNoErrors()->assertRedirect('https://sandbox-api.iyzipay.com/checkoutform/test');
        $this->assertDatabaseHas('orders', ['user_id' => $user->id, 'total_amount' => 200, 'status' => 'pending', 'payment_method' => 'iyzico']);
        $this->assertDatabaseHas('order_items', ['product_id' => $product->id, 'quantity' => 2, 'unit_price' => 100, 'total_price' => 200]);
        $this->assertEquals(8, $product->fresh()->stock);
        $this->assertNull(session('cart'));
    }
}
