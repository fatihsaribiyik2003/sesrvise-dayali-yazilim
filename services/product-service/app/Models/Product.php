<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Product extends Model
{
    use SoftDeletes;
    protected $fillable = ['category_id','name','slug','sku','description','price','discount_price','stock','is_active'];
    protected $casts = ['price'=>'decimal:2','discount_price'=>'decimal:2','stock'=>'integer','is_active'=>'boolean'];
    public function images() { return $this->hasMany(ProductImage::class)->orderBy('position'); }
    public function category() { return $this->belongsTo(Category::class); }
}
