<?php
namespace App\Console\Commands;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class ImportLegacyCatalog extends Command
{
    protected $signature='legacy:import-catalog {file} {--map=}';
    protected $description='Import the legacy catalog without overwriting service edits';
    public function handle(): int
    {
        $payload=json_decode(file_get_contents($this->argument('file')),true,512,JSON_THROW_ON_ERROR);
        validator($payload,['schema_version'=>'required|in:1','categories'=>'required|array','products'=>'required|array',
            'categories.*.legacy_id'=>'required|integer|min:1|distinct','categories.*.slug'=>'required|string|distinct',
            'products.*.legacy_id'=>'required|integer|min:1|distinct','products.*.price'=>'required|numeric|min:0',
            'products.*.stock'=>'required|integer|min:0'])->validate();
        $map=DB::transaction(function()use($payload){
            $categories=[];$products=[];
            foreach($payload['categories'] as $row){
                $category=Category::withTrashed()->where('legacy_id',$row['legacy_id'])->first();
                if(!$category){abort_if(Category::withTrashed()->where('slug',$row['slug'])->exists(),409,'Category slug collision');
                    $category=new Category();$category->forceFill(collect($row)->only(['legacy_id','name','slug','is_active','deleted_at'])->all())->save();}
                $categories[$row['legacy_id']]=$category->id;
            }
            foreach($payload['categories'] as $row)if($row['parent_legacy_id']??null)Category::withTrashed()->whereKey($categories[$row['legacy_id']])->update(['parent_id'=>$categories[$row['parent_legacy_id']]??null]);
            foreach($payload['products'] as $row){
                // The legacy catalog permitted missing SKUs; assign a stable service SKU.
                $row['sku']=$row['sku']?:'LEGACY-'.$row['legacy_id'];
                $product=Product::withTrashed()->where('legacy_id',$row['legacy_id'])->first();
                if(!$product){
                    abort_unless(isset($categories[$row['category_legacy_id']]),422,'Missing category mapping');
                    abort_if(Product::withTrashed()->where('slug',$row['slug'])->orWhere('sku',$row['sku'])->exists(),409,'Product slug/SKU collision');
                    $product=new Product();$product->forceFill(collect($row)->only(['legacy_id','name','slug','sku','description','price','discount_price','stock','is_active','deleted_at'])->all()+['category_id'=>$categories[$row['category_legacy_id']]])->save();
                    foreach($row['images']??[] as $image)$product->images()->create($image);
                }
                $products[$row['legacy_id']]=$product->id;
            }
            return $products;
        },3);
        file_put_contents($this->option('map')?:dirname($this->argument('file')).'/product-map.json',json_encode($map,JSON_THROW_ON_ERROR));
        $this->info('Catalog mapping complete: '.count($map));return self::SUCCESS;
    }
}
