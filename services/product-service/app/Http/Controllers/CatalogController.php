<?php
namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogController extends Controller
{
    public function index(Request $r, string $version)
    {
        $r->validate(['per_page'=>'sometimes|integer|min:1|max:100','search'=>'sometimes|nullable|string|max:255','category_id'=>'sometimes|integer']);
        $query = Product::with(['category','images'])->where('is_active',true)
            ->when($r->input('search'), fn ($q,$s) => $q->where('name','like',"%$s%"))
            ->when($r->input('category_id'), fn ($q,$id) => $q->where('category_id',$id))->orderBy('id');
        $page = $query->paginate($r->integer('per_page',15));
        if ($version === 'v2') return response()->json(['api_version'=>'v2','data'=>$page->items(),'meta'=>['total'=>$page->total(),'current_page'=>$page->currentPage(),'per_page'=>$page->perPage(),'last_page'=>$page->lastPage()]]);
        return response()->json($page);
    }
    public function show(Request $r, string $version, Product $product)
    {
        abort_unless($product->is_active,404);
        return response()->json(['data'=>$product->load(['category','images'])]);
    }
    public function bySlug(Request $r,string $version,string $slug)
    {
        return $this->show($r,$version,Product::where('slug',$slug)->where('is_active',true)->firstOrFail());
    }
    public function adminIndex(Request $r)
    {
        $r->validate(['per_page'=>'sometimes|integer|min:1|max:100']);
        return response()->json(Product::with(['category','images'])->latest('id')->paginate($r->integer('per_page',25)));
    }
    private function rules(bool $update = false): array
    {
        $required = $update ? 'sometimes' : 'required';
        return ['category_id'=>"$required|integer|exists:categories,id", 'name'=>"$required|string|max:255",
            'slug'=>"$required|string|max:255|alpha_dash", 'sku'=>"$required|string|max:255",
            'description'=>'nullable|string', 'price'=>"$required|numeric|min:0|max:9999999999.99",'discount_price'=>'nullable|numeric|min:0|max:9999999999.99',
            'stock'=>"$required|integer|min:0|max:2147483647", 'is_active'=>'sometimes|boolean',
            'images'=>'sometimes|array|max:10','images.*'=>['required','string','max:2048','regex:~^(https?://[^\s]+|/(images|storage)/[^\s]+)$~']];
    }
    public function store(Request $r)
    {
        $data = $r->validate($this->rules()+[]);
        abort_if(isset($data['discount_price']) && $data['discount_price']>$data['price'],422,'Discount price exceeds price');
        $r->validate(['slug'=>'unique:products,slug','sku'=>'unique:products,sku']);
        $product = DB::transaction(function () use ($data) {
            $product = Product::create(collect($data)->except('images')->all());
            foreach ($data['images'] ?? [] as $position=>$url) $product->images()->create(compact('url','position'));
            return $product;
        });
        return response()->json(['data'=>$product->load('images')],201);
    }
    public function update(Request $r, string $version, Product $product)
    {
        $data = $r->validate($this->rules(true));
        abort_if(isset($data['discount_price']) && $data['discount_price']>($data['price']??$product->price),422,'Discount price exceeds price');
        $r->validate(['slug'=>'sometimes|unique:products,slug,'.$product->id,'sku'=>'sometimes|unique:products,sku,'.$product->id]);
        DB::transaction(function () use ($product,$data) {
            $locked = Product::lockForUpdate()->findOrFail($product->id);
            if (array_key_exists('stock',$data)) {
                abort_if(DB::table('stock_reservations')->where('product_id',$locked->id)->where('status','reserved')->exists(),409,'Active reservations prevent stock overwrite');
            }
            $locked->update(collect($data)->except('images')->all());
            if (array_key_exists('images',$data)) {
                $locked->images()->delete();
                foreach ($data['images'] as $position=>$url) $locked->images()->create(compact('url','position'));
            }
        });
        return response()->json(['data'=>$product->fresh(['images'])]);
    }
    public function destroy(Request $r, string $version, Product $product)
    {
        $product->delete(); return response()->noContent();
    }
    public function categories() { return response()->json(['data'=>Category::where('is_active',true)->orderBy('id')->get()]); }
    public function adminCategories() { return response()->json(['data'=>Category::orderBy('id')->get()]); }
    public function storeCategory(Request $r)
    {
        return response()->json(['data'=>Category::create($r->validate(['name'=>'required|string|max:255','slug'=>'required|alpha_dash|max:255|unique:categories,slug','is_active'=>'sometimes|boolean','parent_id'=>'nullable|integer|exists:categories,id']))],201);
    }
    public function updateCategory(Request $r, string $version, Category $category)
    {
        $category->update($r->validate(['name'=>'sometimes|required|string|max:255','slug'=>'sometimes|required|alpha_dash|max:255|unique:categories,slug,'.$category->id,'is_active'=>'sometimes|boolean','parent_id'=>'nullable|integer|exists:categories,id|not_in:'.$category->id]));
        return response()->json(['data'=>$category]);
    }
    public function destroyCategory(Request $r, string $version, Category $category)
    {
        abort_if(Product::withTrashed()->where('category_id',$category->id)->exists(),409,'Category has products');
        $category->delete(); return response()->noContent();
    }
}
