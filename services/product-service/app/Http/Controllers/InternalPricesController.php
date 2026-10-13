<?php
namespace App\Http\Controllers;
use App\Services\CatalogPricing;
use Illuminate\Http\Request;
class InternalPricesController extends Controller
{
    public function __invoke(Request $request,CatalogPricing $pricing)
    {
        $data=$request->validate(['product_ids'=>'required|array|min:1|max:100',
            'product_ids.*'=>'required|integer|min:1|distinct']);
        return response()->json(['data'=>$pricing->quote($data['product_ids'])]);
    }
}
