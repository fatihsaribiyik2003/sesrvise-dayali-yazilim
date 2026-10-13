<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductCatalog;
use Illuminate\Support\Str;

class ProductCatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $catalog = ProductCatalog::all();

        // 1. Kategorileri oluştur
        $categories = [
            'Oyuncak',
            'Pelüş',
            'Sırt Çantası',
            'Kutu Oyunu',
            'Eğitim'
        ];

        $categoryMap = [];
        foreach ($categories as $categoryName) {
            $cat = Category::firstOrCreate([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
            ]);
            $categoryMap[$categoryName] = $cat->id;
        }

        // 2. Ürünleri oluştur
        foreach ($catalog as $slug => $item) {
            $catId = $categoryMap[$item['category']] ?? $categoryMap['Oyuncak'];

            $product = Product::firstOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $catId,
                    'name' => $item['name'],
                    'description' => $item['subtitle'],
                    'price' => $item['price'],
                    'discount_price' => $item['old_price'],
                    'stock' => collect($item['features'] ?? [])->firstWhere('label', 'Stok')['value'] ?? 10,
                    'is_active' => true,
                ]
            );

            // Resimleri ekle
            if (isset($item['images']) && is_array($item['images'])) {
                foreach ($item['images'] as $index => $imgPath) {
                    $product->images()->firstOrCreate([
                        'image_path' => $imgPath,
                        'is_main' => $index === 0,
                    ]);
                }
            }
        }
    }
}
