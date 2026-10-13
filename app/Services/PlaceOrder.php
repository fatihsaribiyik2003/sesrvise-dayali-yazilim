<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PlaceOrder
{
    public function create(array $cart, array $contact, ?User $user, string $token, ?int $expectedCents = null): Order
    {
        return DB::transaction(function () use ($cart, $contact, $user, $token, $expectedCents) {
            $existing = Order::where('checkout_token', $token)->first();
            if ($existing) return $existing;
            if (!$cart) throw ValidationException::withMessages(['cart' => 'Sepetiniz boş.']);

            $products = Product::active()->whereIn('id', array_column($cart, 'id'))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $quantities = [];
            $totalCents = 0;
            foreach ($cart as $item) {
                $p = $products->get($item['id'] ?? null);
                $quantity = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT);
                if (!$p || $quantity === false || $quantity < 1) {
                    throw ValidationException::withMessages(['cart' => 'Sepetinizde geçersiz veya satıştan kaldırılmış bir ürün var. Lütfen sepetinizi güncelleyin.']);
                }
                $quantities[$p->id] = ($quantities[$p->id] ?? 0) + $quantity;
                $totalCents += (int) round((float) $p->price * 100) * $quantity;
            }
            if ($expectedCents !== null && $totalCents !== $expectedCents) {
                throw ValidationException::withMessages(['cart' => 'Ürün fiyatı değişti. Lütfen güncel toplamı kontrol ediniz.']);
            }
            foreach ($quantities as $id => $quantity) {
                // Conditional update also protects against concurrent orders on the last item.
                if (Product::whereKey($id)->where('stock', '>=', $quantity)->decrement('stock', $quantity) !== 1) {
                    throw ValidationException::withMessages(['cart' => $products[$id]->name.' için yeterli stok kalmadı. Lütfen sepetinizi güncelleyin.']);
                }
            }
            if (!$user) {
                $user = User::create([
                    'name' => $contact['name'], 'email' => $contact['email'], 'phone' => $contact['phone'],
                    'password' => Hash::make($contact['password'] ?? Str::random(40)),
                ]);
            }
            $order = Order::create([
                'user_id' => $user->id, 'status' => 'pending', 'total_amount' => $totalCents / 100,
                'shipping_address' => $contact['address'], 'billing_address' => $contact['address'],
                'payment_method' => 'pending', 'checkout_token' => $token, 'stock_reserved' => true,
                'contact_name' => $contact['name'], 'contact_email' => $contact['email'], 'contact_phone' => $contact['phone'],
            ]);
            foreach ($cart as $item) {
                $p = $products[$item['id']];
                $order->items()->create([
                    'product_id' => $p->id, 'product_name' => $p->name,
                    'options' => $item['options'] ?? ['Standart'],
                    'quantity' => $item['quantity'], 'unit_price' => $p->price,
                    'total_price' => (int) round((float) $p->price * 100) * $item['quantity'] / 100,
                ]);
            }
            return $order;
        });
    }
}
