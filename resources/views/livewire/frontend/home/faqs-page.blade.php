<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new
#[Layout('components.layouts.frontend-inside')]
class extends Component {
    //
}; ?>

<div class="bg-gray-50/50 pt-24 pb-16 sm:pt-32 sm:pb-24 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Üst Başlık -->
        <div class="text-center mb-16">
            <h1 class="text-sm text-[#911c27] font-bold tracking-widest uppercase mb-4">Müşteri İlişkileri</h1>
            <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6 drop-shadow-sm tracking-tight">Sıkça Sorulan Sorular</h2>
            <div class="w-16 h-1 bg-[#911c27] mx-auto rounded-full mb-8"></div>
            <p class="text-xl text-gray-600 leading-relaxed">
                Aklınıza takılan soruların cevaplarını burada bulabilirsiniz. Özel bir sorunuz varsa bizimle iletişime geçmekten çekinmeyin.
            </p>
        </div>

        <!-- SSS Akordeon Listesi (Alpine.js) -->
        <div class="space-y-4" x-data="{ activeAccordion: 1, activeCategory: 'urunler' }">
            
            <!-- Kategori Tabları -->
            <div class="flex flex-wrap justify-center gap-2 mb-10">
                <button @click="activeCategory = 'urunler'; activeAccordion = null" :class="activeCategory === 'urunler' ? 'bg-[#911c27] text-white shadow-md' : 'bg-white text-gray-600 hover:bg-gray-100'" class="px-6 py-2 rounded-full font-bold transition-all duration-300">Ürünler</button>
                <button @click="activeCategory = 'kargo'; activeAccordion = null" :class="activeCategory === 'kargo' ? 'bg-[#911c27] text-white shadow-md' : 'bg-white text-gray-600 hover:bg-gray-100'" class="px-6 py-2 rounded-full font-bold transition-all duration-300">Kargo & Teslimat</button>
                <button @click="activeCategory = 'iade'; activeAccordion = null" :class="activeCategory === 'iade' ? 'bg-[#911c27] text-white shadow-md' : 'bg-white text-gray-600 hover:bg-gray-100'" class="px-6 py-2 rounded-full font-bold transition-all duration-300">İade & Değişim</button>
                <button @click="activeCategory = 'diger'; activeAccordion = null" :class="activeCategory === 'diger' ? 'bg-[#911c27] text-white shadow-md' : 'bg-white text-gray-600 hover:bg-gray-100'" class="px-6 py-2 rounded-full font-bold transition-all duration-300">Diğer</button>
            </div>

            <!-- Soru 1 (Ürünler) -->
            <div x-show="activeCategory === 'urunler'" x-transition class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                <button @click="activeAccordion = activeAccordion === 1 ? null : 1" class="w-full px-8 py-6 text-left flex justify-between items-center focus:outline-none">
                    <span class="text-lg font-bold" :class="activeAccordion === 1 ? 'text-[#911c27]' : 'text-gray-900'">Peluş oyuncaklarınızı nasıl temizlemeliyim?</span>
                    <svg class="w-6 h-6 transform transition-transform duration-300" :class="activeAccordion === 1 ? 'rotate-180 text-[#911c27]' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="activeAccordion === 1" x-collapse x-cloak>
                    <div class="px-8 pb-6 text-gray-600 leading-relaxed">
                        Oyuncaklarımızın yapısı bozulmaması için çamaşır makinesinde yıkanmasını önermiyoruz. Hafif nemli bir bez ve doğal sabun kullanarak yüzey temizliği yapmanız, ardından oda sıcaklığında kurumaya bırakmanız en sağlıklı yöntemdir.
                    </div>
                </div>
            </div>

            <!-- Soru 2 (Ürünler) -->
            <div x-show="activeCategory === 'urunler'" x-transition class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                <button @click="activeAccordion = activeAccordion === 2 ? null : 2" class="w-full px-8 py-6 text-left flex justify-between items-center focus:outline-none">
                    <span class="text-lg font-bold" :class="activeAccordion === 2 ? 'text-[#911c27]' : 'text-gray-900'">Kullanılan malzemeler çocuklar için güvenli mi?</span>
                    <svg class="w-6 h-6 transform transition-transform duration-300" :class="activeAccordion === 2 ? 'rotate-180 text-[#911c27]' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="activeAccordion === 2" x-collapse x-cloak>
                    <div class="px-8 pb-6 text-gray-600 leading-relaxed">
                        Kesinlikle. Ürünlerimizde tamamen anti-alerjik, organik boyalı kumaşlar ve birinci sınıf silikon elyaf kullanıyoruz. Tüm ürünlerimiz uluslararası oyuncak güvenliği standartlarına (CE ve EN71) uygun olarak İzmir atölyemizde üretilmektedir.
                    </div>
                </div>
            </div>

            <!-- Soru 3 (İade) -->
            <div x-show="activeCategory === 'iade'" x-transition class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                <button @click="activeAccordion = activeAccordion === 3 ? null : 3" class="w-full px-8 py-6 text-left flex justify-between items-center focus:outline-none">
                    <span class="text-lg font-bold" :class="activeAccordion === 3 ? 'text-[#911c27]' : 'text-gray-900'">İade ve değişim süreciniz nasıl işliyor?</span>
                    <svg class="w-6 h-6 transform transition-transform duration-300" :class="activeAccordion === 3 ? 'rotate-180 text-[#911c27]' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="activeAccordion === 3" x-collapse x-cloak>
                    <div class="px-8 pb-6 text-gray-600 leading-relaxed">
                        Satın aldığınız ürün kullanılmamış ve etiketleri sökülmemiş olmak şartıyla, teslim tarihinden itibaren 14 gün içinde koşulsuz iade edilebilir. Kişiselleştirilmiş (isme özel) ürünlerde üretim hatası dışındaki iadeler kabul edilememektedir.
                    </div>
                </div>
            </div>

            <!-- Soru 4 (Kargo / Diğer) -->
            <div x-show="activeCategory === 'kargo' || activeCategory === 'diger'" x-transition class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                <button @click="activeAccordion = activeAccordion === 4 ? null : 4" class="w-full px-8 py-6 text-left flex justify-between items-center focus:outline-none">
                    <span class="text-lg font-bold" :class="activeAccordion === 4 ? 'text-[#911c27]' : 'text-gray-900'">Toptan sipariş verebilir miyim?</span>
                    <svg class="w-6 h-6 transform transition-transform duration-300" :class="activeAccordion === 4 ? 'rotate-180 text-[#911c27]' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="activeAccordion === 4" x-collapse x-cloak>
                    <div class="px-8 pb-6 text-gray-600 leading-relaxed">
                        Evet, kurumsal müşterilerimiz ve butik mağazalar için özel toptan satış anlaşmalarımız bulunmaktadır. Minimum sipariş adetleri ve özel iskontolar hakkında bilgi almak için 'Hizmetlerimiz' sayfasından bize ulaşabilirsiniz.
                    </div>
                </div>
            </div>
            
        </div>

        <!-- İletişim Çağrısı -->
        <div class="mt-16 text-center bg-white rounded-3xl p-10 border border-red-100 shadow-[0_10px_40px_rgba(145,28,39,0.05)]">
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Başka bir sorunuz mu var?</h3>
            <p class="text-gray-500 mb-8">Ekibimiz size yardımcı olmaktan mutluluk duyacaktır.</p>
            <a href="mailto:info@ikutoys.com" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white bg-[#911c27] border border-transparent rounded-full shadow-lg hover:bg-black hover:shadow-xl transition-all duration-300">
                Bizimle İletişime Geçin
            </a>
        </div>
        
    </div>
</div>
