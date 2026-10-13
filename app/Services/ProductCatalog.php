<?php

namespace App\Services;

/**
 * @deprecated Ürünler veritabanına taşındı. (Faz 4)
 * Lütfen \App\Models\Product kullanın.
 */
class ProductCatalog
{
    /** @var array<string, mixed>|null */
    private static ?array $catalog = null;

    public static function all(): array
    {
        if (self::$catalog !== null) {
            return self::$catalog;
        }

        self::$catalog = [
            // 1. İku Kalp Arkadaşım Teddy Ayıcık
            'teddy-ayicik-30cm' => [
                'id' => 1, 'slug' => 'teddy-ayicik-30cm',
                'name' => 'İku Kalp Arkadaşım Teddy Ayıcık',
                'subtitle' => '30 cm - Sevimli & Yumuşak',
                'category' => 'Oyuncak',
                'price' => 990, 'old_price' => null,
                'badge' => 'Son Ürün',
                'rating' => 5, 'reviews' => 45,
                'description' => 'İku Kalp Arkadaşım Teddy Ayıcık, sevdiklerinize hediye edebileceğiniz en yumuşak kalpli dost. Özel tasarımı ve yüksek kaliteli peluş dokusuyla vazgeçilmez bir uyku arkadaşı.',
                'features' => ['30 cm boy', 'Kaliteli peluş malzeme', 'Elde yıkanabilir (30 derece)', 'Anti-alerjik dolgu'],
                'care' => 'Elde veya hassas programda 30 derecede yıkayınız. Kurutma makinesine atmayınız.',
                'sizes' => [['label' => 'Standart', 'cm' => '30 cm']],
                'images' => ['/images/shopier/product_1.JPG'],
                'tags' => ['Teddy', 'Ayıcık', 'Son Ürün'],
                'initial_stock' => 1
            ],
            // 2. İkubu Uyku Arkadaşım Tavşan Ekru
            'uyku-arkadasim-tavsan-ekru' => [
                'id' => 2, 'slug' => 'uyku-arkadasim-tavsan-ekru',
                'name' => 'İkubu Uyku Arkadaşım Tavşan - Ekru',
                'subtitle' => '30 cm - Uyku Dostu',
                'category' => 'Tavşan',
                'price' => 882, 'old_price' => null,
                'badge' => null,
                'rating' => 5, 'reviews' => 32,
                'description' => 'Çocukların güvenle uykuya dalması için tasarlanan uzun kulaklı, ekstra yumuşak uyku arkadaşı tavşan. Ekru rengiyle sakinleştirici bir tasarıma sahip.',
                'features' => ['30 cm uzunluk', 'Ekstra yumuşak pamuklu doku', 'Güvenli dikiş ve malzeme', 'Bebekler için uygun'],
                'care' => '30 derecede hassas yıkama önerilir.',
                'sizes' => [['label' => 'Standart', 'cm' => '30 cm']],
                'images' => ['/images/shopier/product_2.jpg'],
                'tags' => ['Tavşan', 'Uyku', 'Ekru'],
                'initial_stock' => 12
            ],
            // 3. İkubu Uyku Arkadaşım Tavşan Gri
            'uyku-arkadasim-tavsan-gri' => [
                'id' => 3, 'slug' => 'uyku-arkadasim-tavsan-gri',
                'name' => 'İkubu Uyku Arkadaşım Tavşan - Gri',
                'subtitle' => '30 cm - Uyku Dostu',
                'category' => 'Tavşan',
                'price' => 882, 'old_price' => null,
                'badge' => null,
                'rating' => 4, 'reviews' => 21,
                'description' => 'Uzun kulaklı sevimli gri tavşan. Yumuşacık yapısıyla uyku vakitlerinin en yakın arkadaşı olacak.',
                'features' => ['30 cm uzunluk', 'Uyku arkadaşı', 'Bebek dostu'],
                'care' => 'Hassas yıkama 30 derece.',
                'sizes' => [['label' => 'Standart', 'cm' => '30 cm']],
                'images' => ['/images/shopier/product_3.jpg'],
                'tags' => ['Tavşan', 'Uyku', 'Gri'],
                'initial_stock' => 8
            ],
            // 4. İkubu Uyku Arkadaşım Tavşan Pembe
            'uyku-arkadasim-tavsan-pembe' => [
                'id' => 4, 'slug' => 'uyku-arkadasim-tavsan-pembe',
                'name' => 'İkubu Uyku Arkadaşım Tavşan - Pembe',
                'subtitle' => '30 cm - Uyku Dostu',
                'category' => 'Tavşan',
                'price' => 882, 'old_price' => null,
                'badge' => null,
                'rating' => 5, 'reviews' => 44,
                'description' => 'Şirin pembe rengi ve yumuşacık dokusuyla İkubu tavşan, çocuk odalarının vazgeçilmezi.',
                'features' => ['30 cm uzunluk', 'Anti-alerjik', 'Uyku arkadaşı'],
                'care' => 'Makinede hassas ayarda 30 derecede yıkanabilir.',
                'sizes' => [['label' => 'Standart', 'cm' => '30 cm']],
                'images' => ['/images/shopier/product_4.jpg'],
                'tags' => ['Tavşan', 'Pembe', 'Uyku'],
                'initial_stock' => 5
            ],
            // 5. İku Peluş Dostum Civciv
            'pelus-dostum-civciv' => [
                'id' => 5, 'slug' => 'pelus-dostum-civciv',
                'name' => 'İku Peluş Dostum Civciv',
                'subtitle' => '22 cm',
                'category' => 'Peluş',
                'price' => 782, 'old_price' => null,
                'badge' => null,
                'rating' => 5, 'reviews' => 12,
                'description' => 'Sevimli sarı peluş civciv. Mini boyutuyla her yere taşınabilir küçük bir dost.',
                'features' => ['22 cm', 'Sevimli tasarım', 'Hafif ve taşınabilir'],
                'care' => '30°C elde veya hassas yıkama.',
                'sizes' => [['label' => 'Standart', 'cm' => '22 cm']],
                'images' => ['/images/shopier/product_5.jpg'],
                'tags' => ['Civciv', 'Peluş'],
                'initial_stock' => 15
            ],
            // 6. İku Peluş Dostum Kuzucuk 20 cm
            'pelus-dostum-kuzucuk' => [
                'id' => 6, 'slug' => 'pelus-dostum-kuzucuk',
                'name' => 'İku Peluş Dostum Kuzucuk',
                'subtitle' => '20 cm',
                'category' => 'Kuzu',
                'price' => 782, 'old_price' => null,
                'badge' => null,
                'rating' => 5, 'reviews' => 19,
                'description' => 'Yumuşacık peluş kuzu. Küçük eller için ideal boyutta, sevimli mi sevimli bir arkadaş.',
                'features' => ['20 cm', 'Yumuşak dolgu'],
                'care' => 'Sadece elde yıkama önerilir.',
                'sizes' => [['label' => 'Standart', 'cm' => '20 cm']],
                'images' => ['/images/shopier/product_6.jpg'],
                'tags' => ['Kuzu', 'Peluş'],
                'initial_stock' => 10
            ],
            // 7. İku Peluş Dostum Tilki 22 cm
            'pelus-dostum-tilki' => [
                'id' => 7, 'slug' => 'pelus-dostum-tilki',
                'name' => 'İku Peluş Dostum Tilki',
                'subtitle' => '22 cm',
                'category' => 'Peluş',
                'price' => 782, 'old_price' => null,
                'badge' => null,
                'rating' => 5, 'reviews' => 24,
                'description' => 'Kurnaz ama bir o kadar tatlı peluş tilki. Canlı renkleriyle dikkat çeker.',
                'features' => ['22 cm', 'Yüksek kaliteli boya ve kumaş'],
                'care' => 'Makinede yıkanabilir (30 derece).',
                'sizes' => [['label' => 'Standart', 'cm' => '22 cm']],
                'images' => ['/images/shopier/product_7.jpg'],
                'tags' => ['Tilki', 'Peluş'],
                'initial_stock' => 7
            ],
            // 8. İku Peluş Dostum Kedi 20 cm
            'pelus-dostum-kedi' => [
                'id' => 8, 'slug' => 'pelus-dostum-kedi',
                'name' => 'İku Peluş Dostum Kedi',
                'subtitle' => '20 cm',
                'category' => 'Peluş',
                'price' => 782, 'old_price' => null,
                'badge' => null,
                'rating' => 4, 'reviews' => 15,
                'description' => 'Miyav! Sevimli peluş kedicik miniklere en güzel sürpriz.',
                'features' => ['20 cm', 'Oyuncak ve uyku arkadaşı'],
                'care' => 'Elde yıkama 30 derece.',
                'sizes' => [['label' => 'Standart', 'cm' => '20 cm']],
                'images' => ['/images/shopier/product_8.jpg'],
                'tags' => ['Kedi', 'Peluş'],
                'initial_stock' => 6
            ],
            // 9. Peluş Dostum Kurbağa 20 cm
            'pelus-dostum-kurbaga' => [
                'id' => 9, 'slug' => 'pelus-dostum-kurbaga',
                'name' => 'Peluş Dostum Kurbağa',
                'subtitle' => '20 cm',
                'category' => 'Peluş',
                'price' => 782, 'old_price' => null,
                'badge' => null,
                'rating' => 5, 'reviews' => 9,
                'description' => 'Komik ve şirin kurbağa peluş. Doğa sever minikler için.',
                'features' => ['20 cm', 'Canlı yeşil renk'],
                'care' => 'Makinede hassas yıkama.',
                'sizes' => [['label' => 'Standart', 'cm' => '20 cm']],
                'images' => ['/images/shopier/product_9.jpg'],
                'tags' => ['Kurbağa', 'Peluş'],
                'initial_stock' => 9
            ],
            // 10. İku Peluş Dostum Kuzu 20 cm
            'pelus-dostum-kuzu' => [
                'id' => 10, 'slug' => 'pelus-dostum-kuzu',
                'name' => 'İku Peluş Dostum Kuzu',
                'subtitle' => '20 cm',
                'category' => 'Kuzu',
                'price' => 782, 'old_price' => null,
                'badge' => null,
                'rating' => 5, 'reviews' => 11,
                'description' => 'Standart kuzu modelimiz. Ekstra pamuk dolgusu.',
                'features' => ['20 cm'],
                'care' => 'Elde yıkama.',
                'sizes' => [['label' => 'Standart', 'cm' => '20 cm']],
                'images' => ['/images/shopier/product_10.jpg'],
                'tags' => ['Kuzu'],
                'initial_stock' => 10
            ],
            // 11. Pembe Kazaklı Kuzu
            'pembe-kazakli-kuzu' => [
                'id' => 11, 'slug' => 'pembe-kazakli-kuzu',
                'name' => 'İku Pembe Kazaklı Peluş Dostum Kuzu',
                'subtitle' => '20 cm',
                'category' => 'Kuzu',
                'price' => 850, 'old_price' => null,
                'badge' => null,
                'rating' => 5, 'reviews' => 25,
                'description' => 'Özel örgü pembe kazağıyla sıcacık bir görünüme sahip peluş kuzu.',
                'features' => ['20 cm', 'Özel örgü kazak'],
                'care' => 'Elde yıkama.',
                'sizes' => [['label' => 'Standart', 'cm' => '20 cm']],
                'images' => ['/images/shopier/product_11.jpg'],
                'tags' => ['Kuzu', 'Kazaklı'],
                'initial_stock' => 4
            ],
            // 12. 30'lu Paket
            'teddy-30-paket' => [
                'id' => 12, 'slug' => 'teddy-30-paket',
                'name' => 'İku Kalp Arkadaşım Teddy Ayıcık 30\'lu Paket',
                'subtitle' => '30 cm - Toptan Paket',
                'category' => 'Paket',
                'price' => 17100, 'old_price' => null,
                'badge' => '30\'lu Paket',
                'rating' => 5, 'reviews' => 3,
                'description' => 'Organizasyonlar, doğum günleri ve kreşler için toplu paket.',
                'features' => ['30 Adet Teddy Ayıcık', '30 cm her biri'],
                'care' => 'Standart bakım talimatları geçerlidir.',
                'sizes' => [['label' => 'Standart', 'cm' => '30 cm']],
                'images' => ['/images/shopier/product_12.jpg'],
                'tags' => ['Paket', 'Toptan'],
                'initial_stock' => 2
            ],
            // 13. 15'li Paket
            'teddy-15-paket' => [
                'id' => 13, 'slug' => 'teddy-15-paket',
                'name' => 'İku Kalp Arkadaşım Teddy Ayıcık 15\'li Paket',
                'subtitle' => '30 cm - İndirimli',
                'category' => 'Paket',
                'price' => 9000, 'old_price' => 10425,
                'badge' => '%14 İndirim',
                'rating' => 5, 'reviews' => 8,
                'description' => 'Özel indirimli 15 adet Teddy Ayıcık seti.',
                'features' => ['15 Adet Teddy Ayıcık', '30 cm her biri', 'Özel koli'],
                'care' => 'Standart.',
                'sizes' => [['label' => 'Standart', 'cm' => '30 cm']],
                'images' => ['/images/shopier/product_13.jpg'],
                'tags' => ['Paket', 'İndirim'],
                'initial_stock' => 3
            ],
            // 14. Chef Ayıcık
            'chef-ayicik' => [
                'id' => 14, 'slug' => 'chef-ayicik',
                'name' => 'Chef Ayıcık Kişiye Özel İsim Baskılı',
                'subtitle' => 'Kişiye Özel Tasarım',
                'category' => 'Kişiye Özel',
                'price' => 3250, 'old_price' => null,
                'badge' => 'Son Ürün',
                'rating' => 5, 'reviews' => 17,
                'description' => 'Mutfak severler ve şefler için özel tasarım! İsme özel baskılı şef şapkası ve önlüğüyle bu teddy ayıcık mutfağınıza neşe katacak.',
                'features' => ['İsme özel baskı', 'Özel şef kıyafeti', 'Premium kalite'],
                'care' => '30°C elde yıkama. Önceden şapkayı çıkartın.',
                'sizes' => [['label' => 'Standart', 'cm' => '45 cm']],
                'images' => ['/images/shopier/product_14.jpeg'],
                'tags' => ['Chef', 'Kişiye Özel', 'Son Ürün'],
                'initial_stock' => 1
            ],
            // 15. Mezuniyet Ayıcığı
            'mezuniyet-ayicigi' => [
                'id' => 15, 'slug' => 'mezuniyet-ayicigi',
                'name' => 'Mezuniyet Ayıcığı',
                'subtitle' => 'Akademik Özel Tasarım',
                'category' => 'Kişiye Özel',
                'price' => 2365, 'old_price' => null,
                'badge' => 'Son Ürün',
                'rating' => 5, 'reviews' => 67,
                'description' => 'Mezuniyet heyecanını bu harika akademik peluşla taçlandırın.',
                'features' => ['Baret ve cübbe detaylı', 'Yüksek kalite peluş'],
                'care' => 'Elde yıkama.',
                'sizes' => [['label' => 'Standart', 'cm' => '45 cm']],
                'images' => ['/images/shopier/product_15.jpeg'],
                'tags' => ['Mezuniyet', 'Özel', 'Son Ürün'],
                'initial_stock' => 1
            ],
            // 16. Premium Out-of-Stock (Tükenmiş 1)
            'pilot-iku-ayicigi' => [
                'id' => 16, 'slug' => 'pilot-iku-ayicigi',
                'name' => 'Pilot Ayıcık Koleksiyonu',
                'subtitle' => 'El yapımı (Tükendi)',
                'category' => 'Premium',
                'price' => 4500, 'old_price' => null,
                'badge' => 'Tükendi',
                'rating' => 5, 'reviews' => 120,
                'description' => 'Ünlü Pilot Ayıcık Koleksiyonumuz stokları tükendi. Yeniden üretilmeyecektir.',
                'features' => ['Premium Pilot kıyafeti', 'Sertifikalı'],
                'care' => 'Sadece kuru temizleme.',
                'sizes' => [['label' => 'L', 'cm' => '60 cm']],
                'images' => ['/images/instagramResimleri/pilot-ayicik-onden.jpg'],
                'tags' => ['Pilot', 'Premium', 'Tükendi'],
                'initial_stock' => 0
            ],
            // 17. Premium Out-of-Stock (Tükenmiş 2)
            'premium-hediye-seti-elit' => [
                'id' => 17, 'slug' => 'premium-hediye-seti-elit',
                'name' => 'Elit Hediye Seti',
                'subtitle' => 'Deri kutulu (Tükendi)',
                'category' => 'Premium',
                'price' => 8900, 'old_price' => null,
                'badge' => 'Tükendi',
                'rating' => 5, 'reviews' => 44,
                'description' => 'Deri kaplama özel sandığında sunulan Elit Hediye Seti tamamen tükenmiştir.',
                'features' => ['Deri Sandık', 'Dev Ayıcık (100 cm)'],
                'care' => 'Kuru temizleme.',
                'sizes' => [['label' => 'XL', 'cm' => '100 cm']],
                'images' => ['/images/instagramResimleri/premium-hediye-1.jpg'],
                'tags' => ['Premium', 'Set', 'Tükendi'],
                'initial_stock' => 0
            ],
        ];

        return self::$catalog;
    }
}
