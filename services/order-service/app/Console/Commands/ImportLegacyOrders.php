<?php
namespace App\Console\Commands;
use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;
class ImportLegacyOrders extends Command
{
    protected $signature='legacy:import-orders {file} {--user-map=} {--product-map=}';
    protected $description='Import order history with explicit identity/catalog mappings; never issue payments/events';
    public function handle(): int
    {
        $file=$this->argument('file');$dir=dirname($file);
        $data=json_decode(file_get_contents($file),true,512,JSON_THROW_ON_ERROR);
        $users=json_decode(file_get_contents($this->option('user-map')?:$dir.'/user-map.json'),true,512,JSON_THROW_ON_ERROR);
        $products=json_decode(file_get_contents($this->option('product-map')?:$dir.'/product-map.json'),true,512,JSON_THROW_ON_ERROR);
        $catalogFile=$dir.'/products.json';
        $names=is_file($catalogFile)?collect(json_decode(file_get_contents($catalogFile),true,512,JSON_THROW_ON_ERROR)['products'])->pluck('name','legacy_id')->all():[];
        validator($data,['schema_version'=>'required|in:1','orders'=>'required|array','orders.*.legacy_id'=>'required|integer|distinct',
            'orders.*.total_amount'=>'required|numeric|min:0'])->validate();
        DB::transaction(function()use($data,$users,$products,$names){
            foreach($data['orders'] as $row){
                if(Order::where('legacy_id',$row['legacy_id'])->exists())continue;
                abort_unless(isset($users[$row['user_legacy_id']]),422,'Missing user mapping');
                $status=['paid'=>'completed','shipped'=>'shipped','delivered'=>'delivered','cancelled'=>'legacy_cancelled','pending'=>'legacy_pending'][$row['status']]??'legacy_pending';
                $order=Order::create(['id'=>(string)Uuid::uuid5(Uuid::NAMESPACE_URL,'ikutoys/legacy/order/'.$row['legacy_id']),
                    'legacy_id'=>$row['legacy_id'],'legacy_status'=>$row['status'],'user_id'=>$users[$row['user_legacy_id']],
                    'status'=>$status,'total_amount'=>$row['total_amount'],'shipping'=>$row['shipping'],
                    'idempotency_key'=>'legacy-import-'.$row['legacy_id'],'request_hash'=>hash('sha256','legacy/'.$row['legacy_id']),
                    'correlation_id'=>'legacy-import','payment_id'=>$row['payment_id']??null,'created_at'=>$row['created_at'],
                    'recovery_reason'=>$status==='legacy_pending'?'Legacy payment requires operator reconciliation; no automatic charge or stock release':null]);
                foreach($row['items'] as $item){
                    $item['product_name']=$item['product_name']?:($names[$item['product_legacy_id']]??'Legacy product #'.$item['product_legacy_id']);
                    abort_unless(isset($products[$item['product_legacy_id']]),422,'Missing product mapping');
                    $order->items()->create(collect($item)->only(['product_name','quantity','unit_price','total_price'])->all()+['product_id'=>$products[$item['product_legacy_id']]]);
                }
            }
        },3);
        $this->info('Order history imported without payment or notification events');return self::SUCCESS;
    }
}
