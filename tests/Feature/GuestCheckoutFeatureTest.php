<?php
namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Services\Cart;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Volt\Volt;
use Tests\CheckoutTestCase;

class GuestCheckoutFeatureTest extends CheckoutTestCase
{
    public function test_guest_checkout_creates_account_with_customers_password(): void
    {
        $this->fakeCheckoutGateway();
        $product = Product::factory()->create(['price' => 100, 'stock' => 10, 'is_active' => true]);
        app(Cart::class)->add($product->id, 2);
        Volt::test('frontend.home.payment')
            ->set('guestName', 'Misafir Kullanıcı')->set('guestEmail', 'guest@example.test')
            ->set('guestPhone', '05554443322')->set('guestPassword', 'customer-password')
            ->set('shippingAddress', 'Test Adres 1234')->set('city', 'İstanbul')
            ->set('identityNumber', '11111111111')->call('checkout')
            ->assertHasNoErrors()->assertRedirect('https://sandbox-api.iyzipay.com/checkoutform/test');
        $user = User::where('email', 'guest@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('customer-password', $user->password));
        $this->assertDatabaseHas('orders', ['user_id' => $user->id, 'total_amount' => 200, 'status' => 'pending']);
        $this->assertFalse(session()->has('temp_password'));
        Mail::assertNothingSent();
    }
}
