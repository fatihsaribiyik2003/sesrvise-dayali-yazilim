<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'status', 'total_amount', 
        'shipping_address', 'billing_address', 'payment_method', 'checkout_token', 'stock_reserved',
        'contact_name', 'contact_email', 'contact_phone', 'payment_token', 'payment_url', 'payment_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Caller holds the order row lock inside a transaction.
    public function releaseStock(): void
    {
        if (!$this->stock_reserved) return;
        foreach ($this->items as $item) {
            Product::withTrashed()->whereKey($item->product_id)->increment('stock', $item->quantity);
        }
        $this->update(['stock_reserved' => false]);
    }

    public function changeStatus(string $status): void
    {
        \Illuminate\Support\Facades\DB::transaction(function () use ($status) {
            $order = self::lockForUpdate()->findOrFail($this->id);
            $allowed = ['pending', 'paid', 'shipped', 'delivered', 'cancelled'];
            if (!in_array($status, $allowed, true) || ($order->status === 'cancelled' && $status !== 'cancelled')) {
                throw \Illuminate\Validation\ValidationException::withMessages(['status' => 'Geçersiz sipariş durumu.']);
            }
            if ($order->payment_token && $order->status === 'pending' && $status !== 'pending') {
                throw \Illuminate\Validation\ValidationException::withMessages(['status' => 'Önce iyzico ödeme sonucu doğrulanmalıdır.']);
            }
            if ($status === 'cancelled') $order->releaseStock();
            $order->update(['status' => $status]);
        });
        $this->refresh();
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
        ];
    }
}

