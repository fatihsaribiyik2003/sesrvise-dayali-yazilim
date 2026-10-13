<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
class ExportCommerce extends Command
{
    protected $signature='commerce:export {--directory=}';
    protected $description='Export legacy commerce data without modifying the source database';
    public function handle(): int
    {
        $dir=$this->option('directory')?:base_path('tmp/commerce-export');
        File::ensureDirectoryExists($dir);
        $roles=DB::table('model_has_roles')->join('roles','roles.id','=','model_has_roles.role_id')
            ->where('model_type',\App\Models\User::class)->select('model_id','roles.name')->get()->groupBy('model_id');
        $users=DB::table('users')->get()->map(fn($u)=>['legacy_id'=>$u->id,'name'=>$u->name,'email'=>$u->email,'phone'=>$u->phone??null,
            'password'=>$u->password,'roles'=>($roles[$u->id]??collect())->pluck('name')->all(),
            'email_verified_at'=>$u->email_verified_at,'deleted_at'=>$u->deleted_at??null]);
        $categories=DB::table('categories')->get()->map(fn($c)=>['legacy_id'=>$c->id,'name'=>$c->name,'slug'=>$c->slug,
            'parent_legacy_id'=>$c->parent_id??null,'is_active'=>(bool)($c->is_active??true),'deleted_at'=>$c->deleted_at??null]);
        $images=DB::table('product_images')->when(Schema::hasColumn('product_images','deleted_at'),fn($q)=>$q->whereNull('deleted_at'))->orderBy('sort_order')->get()->groupBy('product_id');
        $products=DB::table('products')->get()->map(function($p)use($images){
            return ['legacy_id'=>$p->id,'category_legacy_id'=>$p->category_id,'name'=>$p->name,'slug'=>$p->slug,'sku'=>$p->sku,
                'description'=>$p->description,'price'=>$p->price,'discount_price'=>$p->discount_price??null,'stock'=>$p->stock,
                'is_active'=>(bool)$p->is_active,'deleted_at'=>$p->deleted_at??null,'images'=>($images[$p->id]??collect())->map(function($i){
                    $path=ltrim($i->image_path,'/');$url=is_file(public_path($path))?'/'.$path:'/storage/'.$path;
                    return ['url'=>$url,'position'=>$i->is_main?0:(int)$i->sort_order+1];
                })->all()];
        });
        $items=DB::table('order_items')->get()->groupBy('order_id');
        $orders=DB::table('orders')->get()->map(fn($o)=>['legacy_id'=>$o->id,'user_legacy_id'=>$o->user_id,'status'=>$o->status,'total_amount'=>$o->total_amount,
            'shipping'=>['name'=>$o->contact_name??'Legacy customer','email'=>$o->contact_email??'','phone'=>$o->contact_phone??'',
                'address'=>$o->shipping_address??'','city'=>''],'created_at'=>$o->created_at,'payment_id'=>$o->payment_id??null,
            'items'=>($items[$o->id]??collect())->map(fn($i)=>['product_legacy_id'=>$i->product_id,'product_name'=>$i->product_name,
                'quantity'=>$i->quantity,'unit_price'=>$i->unit_price,'total_price'=>$i->total_price])->all()]);
        foreach(['users'=>['users'=>$users->all()],'products'=>['categories'=>$categories->all(),'products'=>$products->all()],
                 'orders'=>['orders'=>$orders->all()]] as $name=>$data){
            File::put($dir.'/'.$name.'.json',json_encode(['schema_version'=>1]+$data,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));
        }
        $this->info(sprintf('Exported %d users, %d categories, %d products, %d orders. Source unchanged.',$users->count(),$categories->count(),$products->count(),$orders->count()));
        return self::SUCCESS;
    }
}
