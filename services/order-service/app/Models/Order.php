<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];
    protected $casts = ['shipping'=>'array','total_amount'=>'decimal:2','payment_deadline'=>'datetime','reconciled_at'=>'datetime','payment_initializing'=>'boolean'];
    protected $hidden = ['request_hash','idempotency_key','payment_token'];
    public function items() { return $this->hasMany(OrderItem::class); }
}
