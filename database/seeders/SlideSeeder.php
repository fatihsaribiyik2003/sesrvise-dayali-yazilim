<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Slide; // Slide Modelinizin yolunu kontrol edin

class SlideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $slides = [
            [
                'title' => 'Fikir <br>Oluştur',
                'image' => 'https://cdn.pentayazilim.com/media/media_item/default/179/260/conversions/117-webp.webp',
                'description_title' => 'Fikir Oluştur (Idea Generation)',
                'description' => 'Yenilikçi, özgün veya mevcut bir soruna çözüm sunan fikirleri ortaya koy. "Her şey bir fikirle başlar."',
            ],
            [
                'title' => 'Problemi <br>Tanımla',
                'image' => 'https://cdn.pentayazilim.com/media/media_item/default/173/254/conversions/112-webp.webp',
                'description_title' => 'Problemi Tanımla (Define)',
                'description' => 'Fikrin hangi soruna çözüm ürettiğini, hedef kitleyi ve başarı ölçütlerini netleştir. "Ne çözüyoruz, kim için çözüyoruz?"',
            ],
            [
                'title' => 'Araştır ve <br>Analiz Et',
                'image' => 'https://cdn.pentayazilim.com/media/media_item/default/174/255/conversions/118-webp.webp',
                'description_title' => 'Araştır ve Analiz Et (Research & Feasibility)',
                'description' => 'Mevcut çözümleri, rakipleri, teknolojileri ve fizibiliteyi incele. "Fikrinin ayakları yere basıyor mu?"',
            ],
            [
                'title' => 'Fikir <br>Geliştir',
                'image' => 'https://cdn.pentayazilim.com/media/media_item/default/175/256/conversions/114-webp.webp',
                'description_title' => 'Fikir Geliştir (Concept Development)',
                'description' => 'Çözüm yolunu şekillendir, iş modeli, kullanıcı deneyimi ve teknolojik altyapıyı tanımla. "Fikrini projeye dönüştürmeye hazırlan."',
            ],
            [
                'title' => 'Prototip <br>Oluştur',
                'image' => 'https://cdn.pentayazilim.com/media/media_item/default/176/257/conversions/115-webp.webp',
                'description_title' => 'Prototip Oluştur (Prototype)',
                'description' => 'Çözümün ilk çalışan modelini veya görsel/işlevsel örneğini üret. "Kâğıt üzerindekini gerçeğe yaklaştır."',
            ],
            [
                'title' => 'Test Et',
                'image' => 'https://cdn.pentayazilim.com/media/media_item/default/177/258/conversions/116-webp.webp',
                'description_title' => 'Test Et (Test & Feedback)',
                'description' => 'Prototipi hedef kitleyle veya uzmanlarla dene, geri bildirimlerle iyileştir. "İşe yarıyor mu? Kullanıcı ne diyor?"',
            ],
            [
                'title' => 'Proje <br>Geliştir',
                'image' => 'https://cdn.pentayazilim.com/media/media_item/default/175/256/conversions/114-webp.webp',
                'description_title' => 'Proje Geliştir (Project Development)',
                'description' => 'Teknik dokümantasyon, bütçe, iş planı ve destek başvurularını hazırla. "Fikrini resmî proje haline getir."',
            ],
            [
                'title' => 'Ürüne Dönüştür <br>ve Uygula',
                'image' => 'https://cdn.pentayazilim.com/media/media_item/default/178/259/conversions/113-webp.webp',
                'description_title' => 'Ürüne Dönüştür ve Uygula (Product & Implementation)',
                'description' => 'Proje çıktısını ticarileşebilir ürüne dönüştür, piyasaya sun veya girişim haline getir. "Artık fikir bir ürüne, proje bir girişime dönüştü."',
            ],
        ];

        // Veritabanına toplu ekleme
        Slide::insert($slides);

        // VEYA tek tek oluşturma (Oluşturma/Güncelleme olaylarını tetikler)
        /*
        foreach ($slides as $slideData) {
            Slide::create($slideData);
        }
        */
    }
}
