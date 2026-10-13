<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Validation\ValidationException;

class Cart
{
    public function items(): array
    {
        $rows = session('cart', []);
        $products = Product::with('images')->active()->whereIn('id', array_column($rows, 'id'))->get()->keyBy('id');
        $items = [];
        foreach ($rows as $row) {
            $product = $products->get($row['id'] ?? null);
            if (!$product) {
                $items[] = array_merge($row, ['available' => false, 'stock' => 0]);
                continue;
            }
            $items[] = [
                'id' => $product->id, 'name' => $product->name, 'slug' => $product->slug,
                'price' => $product->price, 'quantity' => (int) $row['quantity'],
                'options' => $row['options'] ?? ['Standart'],
                'image' => $product->images->firstWhere('is_main', true)?->image_path
                    ?? $product->images->first()?->image_path ?? '/images/iku_toys_3d_bear.jpg',
                'stock' => (int) $product->stock, 'available' => true,
            ];
        }
        return $items;
    }

    public function add(int $id, int $quantity = 1, string $size = 'Standart'): void
    {
        if ($quantity < 1 || !in_array($size, ['Standart', 'M', 'L', 'XL'], true)) {
            throw ValidationException::withMessages(['cart' => 'Geçerli bir adet ve seçenek seçiniz.']);
        }
        $product = Product::active()->find($id);
        if (!$product) {
            throw ValidationException::withMessages(['cart' => 'Bu ürün artık satışta değil.']);
        }
        $items = $this->items();
        $total = array_sum(array_column(array_filter($items, fn ($item) => $item['id'] == $id), 'quantity'));
        if ($total + $quantity > $product->stock) {
            throw ValidationException::withMessages(['cart' => 'Stok yetersiz. Sepetiniz dahil en fazla '.$product->stock.' adet alabilirsiniz.']);
        }
        foreach ($items as &$item) {
            if ($item['id'] == $id && $item['options'] === [$size]) {
                $item['quantity'] += $quantity;
                session(['cart' => $items]);
                return;
            }
        }
        unset($item);
        $items[] = ['id' => $id, 'quantity' => $quantity, 'options' => [$size]];
        session(['cart' => $items]);
        session(['cart' => $this->items()]);
    }

    public function change(int $index, int $change): void
    {
        if (!in_array($change, [-1, 1], true)) {
            throw ValidationException::withMessages(['cart' => 'Geçersiz miktar değişikliği.']);
        }
        $items = $this->items();
        if (!isset($items[$index])) return;
        if ($change === 1) {
            $this->add($items[$index]['id'], 1, $items[$index]['options'][0] ?? 'Standart');
        } else {
            $items[$index]['quantity'] = max(1, $items[$index]['quantity'] - 1);
            session(['cart' => $items]);
        }
    }

    public function remove(int $index): void
    {
        $items = $this->items();
        unset($items[$index]);
        session(['cart' => array_values($items)]);
    }

    public function total(): float
    {
        return array_sum(array_map(fn ($item) => (float) ($item['price'] ?? 0) * $item['quantity'], $this->items()));
    }
}
