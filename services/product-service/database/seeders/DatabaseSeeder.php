<?php
namespace Database\Seeders;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $category=Category::firstOrCreate(['slug'=>'plush-toys'],['name'=>'Peluş Oyuncaklar']);
        Product::firstOrCreate(['sku'=>'DEMO-BEAR'],['category_id'=>$category->id,'name'=>'Peluş Ayıcık','slug'=>'demo-bear','price'=>'249.90','stock'=>20,'is_active'=>true]);
    }
}
