<?php
namespace App\Services;
use App\Models\Product;
use Illuminate\Validation\ValidationException;
class CatalogPricing
{
    public function quote(array $ids): array
    {
        $products=Product::whereIn('id',$ids)->where('is_active',true)->orderBy('id')
            ->get(['id','name','price','discount_price']);
        if($products->count()!==count($ids))throw ValidationException::withMessages(['product_ids'=>'Some products are unavailable']);
        return $products->toArray();
    }
}
