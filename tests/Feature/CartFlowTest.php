<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\Cart;
use App\Services\PlaceOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Volt;
use Tests\CheckoutTestCase;

class CartFlowTest extends CheckoutTestCase
{
    private function product(array $attributes = []): Product
    {
        return Product::factory()->create(array_merge(['is_active' => true, 'stock' => 5, 'price' => '99.90', 'discount_price' => null], $attributes));
    }

    private function contact(): array
    {
        return ['name' => 'Test Kullanıcı', 'email' => 'test@example.test', 'phone' => '+905551112233', 'address' => 'Test Mahallesi Test Sokak 12', 'password' => 'test-password'];
    }

    public function test_cart_merges_products_uses_database_price_and_does_not_reserve_stock(): void
    {
        $p = $this->product();
        Volt::test('components.header')->call('addToCart', ['id' => $p->id, 'quantity' => 1, 'price' => 0.01, 'name' => 'Fake']);
        app(Cart::class)->add($p->id, 2);
        $items = app(Cart::class)->items();
        $this->assertCount(1, $items);
        $this->assertSame(3, $items[0]['quantity']);
        $this->assertEquals('99.90', $items[0]['price']);
        $this->assertEquals(5, $p->fresh()->stock);
        app(Cart::class)->change(0, -1);
        $this->assertSame(2, app(Cart::class)->items()[0]['quantity']);
        app(Cart::class)->remove(0);
        $this->assertSame([], app(Cart::class)->items());
    }

    public function test_stock_limit_applies_across_sizes_and_negative_quantities(): void
    {
        $p = $this->product(['stock' => 2]);
        app(Cart::class)->add($p->id, 2, 'M');
        foreach ([[-1, 'M'], [1, 'L']] as [$quantity, $size]) {
            try {
                app(Cart::class)->add($p->id, $quantity, $size);
                $this->fail('Invalid cart mutation was accepted.');
            } catch (ValidationException $e) {
                $this->assertArrayHasKey('cart', $e->errors());
            }
        }
        $this->assertSame(2, app(Cart::class)->items()[0]['quantity']);
    }

    public function test_homepage_cart_uses_real_product_and_persists_session(): void
    {
        $p = $this->product();
        Volt::test('frontend.home.index')->assertSee($p->name)->call('addToCart', $p->id)->assertDispatched('cart-updated');
        $this->assertEquals($p->id, session('cart')[0]['id']);
        Volt::test('components.header')->assertSet('cartItems.0.quantity', 1);
    }

    public function test_order_reprices_reserves_once_and_preserves_options(): void
    {
        $p = $this->product();
        $cart = [['id' => $p->id, 'quantity' => 2, 'price' => 0.01, 'options' => ['L']]];
        $token = (string) Str::uuid();
        $service = app(PlaceOrder::class);
        $order = $service->create($cart, $this->contact(), null, $token);
        $again = $service->create($cart, $this->contact(), null, $token);
        $this->assertSame($order->id, $again->id);
        $this->assertEquals(199.80, $order->total_amount);
        $this->assertEquals(3, $p->fresh()->stock);
        $this->assertSame(['L'], $order->items->first()->options);
        $this->assertEquals(1, Order::count());
    }

    public function test_stock_failure_rolls_back_entire_order_and_guest_account(): void
    {
        $a = $this->product();
        $b = $this->product(['stock' => 0]);
        try {
            app(PlaceOrder::class)->create([['id' => $a->id, 'quantity' => 1], ['id' => $b->id, 'quantity' => 1]], $this->contact(), null, (string) Str::uuid());
            $this->fail('Insufficient stock was accepted.');
        } catch (ValidationException $e) {
            $this->assertEquals(5, $a->fresh()->stock);
            $this->assertSame(0, Order::count());
            $this->assertSame(0, User::count());
        }
    }

    public function test_cancellation_returns_reserved_stock_only_once(): void
    {
        $p = $this->product();
        $order = app(PlaceOrder::class)->create([['id' => $p->id, 'quantity' => 2]], $this->contact(), null, (string) Str::uuid());
        $order->changeStatus('cancelled');
        $order->changeStatus('cancelled');
        $this->assertEquals(5, $p->fresh()->stock);
    }

    private function checkoutComponent()
    {
        return Volt::test('frontend.home.payment')
            ->set('guestName', 'Test Kullanıcı')->set('guestEmail', 'test@example.test')
            ->set('guestPhone', '+905551112233')->set('guestPassword', 'test-password')
            ->set('shippingAddress', 'Test Mahallesi Test Sokak 12')->set('city', 'İstanbul')
            ->set('identityNumber', '11111111111');
    }

    public function test_unconfigured_gateway_does_not_create_orders(): void
    {
        config(['services.iyzico.api_key' => null]);
        $p = $this->product();
        app(Cart::class)->add($p->id);
        $this->checkoutComponent()->call('checkout')->assertHasErrors('checkout');
        $this->assertSame(0, Order::count());
        Http::assertNothingSent();
    }

    public function test_guest_checkout_redirects_to_provider_without_charging_locally(): void
    {
        $p = $this->product();
        app(Cart::class)->add($p->id);
        Http::fake(function ($request) {
            $data = $request->data();
            $this->assertArrayNotHasKey('paymentCard', $data);
            $this->assertEquals('99.90', $data['paidPrice']);
            return Http::response(['status' => 'success', 'conversationId' => $data['conversationId'], 'token' => 'test-token',
                'paymentPageUrl' => 'https://sandbox-api.iyzipay.com/checkoutform/test',
                'signature' => hash_hmac('sha256', $data['conversationId'].':test-token', 'test-secret')]);
        });
        $this->checkoutComponent()->call('checkout')->assertHasNoErrors()->assertRedirect('https://sandbox-api.iyzipay.com/checkoutform/test');
        $order = Order::firstOrFail();
        $this->assertSame('pending', $order->status);
        $this->assertEquals(4, $p->fresh()->stock);
        $this->assertAuthenticatedAs($order->user);
        $this->assertFalse(session()->has('cart'));
        $this->assertFalse(session()->has('temp_password'));
    }

    public function test_failed_initialize_restores_stock_and_keeps_cart(): void
    {
        $p = $this->product();
        app(Cart::class)->add($p->id);
        Http::fake(['*' => Http::response(['status' => 'failure'])]);
        $this->checkoutComponent()->call('checkout')->assertHasErrors('checkout');
        $this->assertEquals(5, $p->fresh()->stock);
        $this->assertSame('cancelled', Order::firstOrFail()->status);
        $this->assertNotEmpty(session('cart'));
    }

    public function test_payment_callback_requires_verified_amount_and_is_idempotent(): void
    {
        $p = $this->product();
        $order = app(PlaceOrder::class)->create([['id' => $p->id, 'quantity' => 1]], $this->contact(), null, (string) Str::uuid());
        $order->update(['payment_token' => 'test-token', 'payment_method' => 'iyzico']);
        $result = ['status' => 'success', 'paymentStatus' => 'SUCCESS', 'paymentId' => 'payment-test', 'currency' => 'TRY',
            'basketId' => (string) $order->id, 'conversationId' => $order->checkout_token, 'paidPrice' => '99.90', 'price' => '99.90', 'token' => 'test-token', 'fraudStatus' => 1];
        $keys = ['paymentStatus', 'paymentId', 'currency', 'basketId', 'conversationId', 'paidPrice', 'price', 'token'];
        $result['signature'] = hash_hmac('sha256', implode(':', array_map(fn ($key) => $result[$key], $keys)), 'test-secret');
        Http::fake(['*' => Http::sequence()->push(array_merge($result, ['signature' => 'forged']))->push($result)->push($result)]);
        $this->post('/odeme/iyzico/callback', ['token' => 'test-token'])->assertStatus(503);
        $this->assertSame('pending', $order->fresh()->status);
        $this->post('/odeme/iyzico/callback', ['token' => 'test-token'])->assertRedirect(route('dashboard'));
        $this->post('/odeme/iyzico/callback', ['token' => 'test-token'])->assertRedirect(route('dashboard'));
        $this->assertSame('paid', $order->fresh()->status);
        $this->assertEquals(4, $p->fresh()->stock);
    }
}
