<?php

namespace App\Support;

use App\Models\Product;
use App\Models\University;
use Illuminate\Support\Str;

class Seo
{
    public static function metadata(): array
    {
        $pages = [
            'home' => ['Kişiye Özel Peluş Oyuncak ve Mezuniyet Hediyeleri', 'IkuToys kişiye özel peluş oyuncaklar, mezuniyet ayıcıkları ve hediye koleksiyonları. Özel tasarımları keşfedin, sevdiklerinize anlamlı bir hediye seçin.'],
            'products' => ['Peluş Oyuncak ve Hediye Koleksiyonu', 'IkuToys peluş oyuncak koleksiyonunu keşfedin. Ürünleri, fiyatları ve kişiye özel hediye seçeneklerini inceleyin.'],
            'about-us' => ['Hakkımızda', 'IkuToys hikâyesini ve kişiye özel oyuncak tasarımına yaklaşımını keşfedin.'],
            'application' => ['Özel Tasarım ve Oyuncak Onarım Başvurusu', 'Kişiye özel oyuncak tasarımı veya oyuncak onarımı için IkuToys ile iletişime geçin ve randevu talebinizi oluşturun.'],
            'faqs' => ['Sıkça Sorulan Sorular', 'IkuToys siparişleri, kişiselleştirme seçenekleri, teslimat ve ürün bakımı hakkında sıkça sorulan soruların yanıtları.'],
            'universities' => ['Üniversiteler', 'IkuToys üniversite sayfalarını ve kurumlara ilişkin bilgileri inceleyin.'],
            'management-directors' => ['Yönetim Kurulu', 'IkuToys yönetim kurulunu tanıyın.'],
            'tanitimlarimiz' => ['Tanıtımlarımız', 'IkuToys tasarımlarını ve tanıtımlarını keşfedin.'],
        ];
        $route = request()->route()?->getName();
        [$title, $description] = $pages[$route] ?? ['IkuToys', 'IkuToys kişiye özel peluş oyuncak ve hediye koleksiyonları.'];
        $canonical = url()->current();
        $image = asset('images/instagramResimleri/iku-marka-yuzu.jpg');
        $schema = [];

        if ($route === 'product-detail') {
            $product = Product::with('images')->active()->where('slug', request()->route('slug'))->first();
            if ($product) {
                $title = $product->name;
                $description = Str::limit(preg_replace('/\s+/u', ' ', strip_tags($product->description ?? '')) ?: $product->name.' ürününü IkuToys koleksiyonunda inceleyin.', 160);
                $images = $product->images->pluck('image_path')->filter()->map(fn ($path) => url($path))->values()->all();
                $image = $images[0] ?? $image;
                $schema[] = array_filter([
                    '@context' => 'https://schema.org', '@type' => 'Product',
                    'name' => $product->name, 'description' => $description,
                    'image' => $images, 'sku' => $product->sku,
                    'brand' => ['@type' => 'Brand', 'name' => 'IkuToys'],
                    'offers' => [
                        '@type' => 'Offer', 'url' => $canonical,
                        'priceCurrency' => 'TRY', 'price' => number_format((float) $product->price, 2, '.', ''),
                        'availability' => $product->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                        'itemCondition' => 'https://schema.org/NewCondition',
                    ],
                ], fn ($value) => $value !== null && $value !== '' && $value !== []);
                $schema[] = [
                    '@context' => 'https://schema.org', '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Anasayfa', 'item' => route('home')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Ürünlerimiz', 'item' => route('products')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $product->name, 'item' => $canonical],
                    ],
                ];
            }
        }
        if ($route === 'university-detail') {
            $university = University::where('slug', request()->route('slug'))->first();
            if ($university) {
                $title = $university->name;
                $description = Str::limit(strip_tags($university->description ?? $title), 160);
            }
        }
        if ($route === 'home') {
            $schema[] = ['@context' => 'https://schema.org', '@type' => 'Organization',
                'name' => 'IkuToys', 'url' => route('home'),
                'email' => config('company.contact.email'), 'telephone' => config('company.contact.phone'),
                'sameAs' => array_values(array_filter(config('company.social', []), fn ($url) => filter_var($url, FILTER_VALIDATE_URL))),
            ];
            $schema[] = ['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => 'IkuToys', 'url' => route('home')];
        }

        return [
            'title' => $title === 'IkuToys' ? $title : $title.' | IkuToys',
            'description' => $description, 'canonical' => $canonical,
            'image' => $image, 'schema' => $schema,
            'robots' => isset($pages[$route]) || in_array($route, ['product-detail', 'university-detail'], true)
                ? 'index, follow, max-image-preview:large' : 'noindex, follow',
        ];
    }
}
