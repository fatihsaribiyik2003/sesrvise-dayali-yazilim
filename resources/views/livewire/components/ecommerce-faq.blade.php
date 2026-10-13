

<section class="py-24">
    <div class="max-w-[1000px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-[#911c27] font-bold tracking-wide uppercase text-sm mb-3">S.S.S.</h2>
            <h3 class="text-3xl md:text-5xl font-extrabold text-gray-900 mb-6 tracking-tight">Sıkça Sorulan Sorular</h3>
            <p class="text-lg text-gray-600">Sipariş, teslimat ve ürünlerimizle ilgili en çok merak edilen soruları sizin için derledik ve yanıtladık.</p>
        </div>
        
        <div class="space-y-4" x-data="{ activeAccordion: null }">
            
            <!-- Soru 1 -->
            <div class="border border-gray-200 rounded-2xl overflow-hidden bg-white shadow-sm hover:shadow-md transition-shadow">
                <button @click="activeAccordion = activeAccordion === 1 ? null : 1" class="w-full flex justify-between items-center p-6 text-left focus:outline-none">
                    <span class="text-lg font-bold text-gray-900" :class="activeAccordion === 1 ? 'text-[#911c27]' : ''">Siparişlerim kaç gün içerisinde kargoya verilir?</span>
                    <svg class="w-6 h-6 transform transition-transform duration-300 text-gray-500" :class="activeAccordion === 1 ? 'rotate-180 text-[#911c27]' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="activeAccordion === 1" x-collapse x-cloak>
                    <div class="p-6 pt-0 text-gray-600 leading-relaxed border-t border-gray-100">
                        Siparişleriniz, ödemeniz onaylandıktan sonra genellikle 1-3 iş günü içerisinde özenle paketlenip kargoya teslim edilmektedir. Kampanya dönemlerinde veya özel tasarım siparişlerinde bu süre nadiren değişiklik gösterebilir.
                    </div>
                </div>
            </div>

            <!-- Soru 2 -->
            <div class="border border-gray-200 rounded-2xl overflow-hidden bg-white shadow-sm hover:shadow-md transition-shadow">
                <button @click="activeAccordion = activeAccordion === 2 ? null : 2" class="w-full flex justify-between items-center p-6 text-left focus:outline-none">
                    <span class="text-lg font-bold text-gray-900" :class="activeAccordion === 2 ? 'text-[#911c27]' : ''">Oyuncaklarınız hangi malzemelerden üretiliyor, çocuklar için güvenli mi?</span>
                    <svg class="w-6 h-6 transform transition-transform duration-300 text-gray-500" :class="activeAccordion === 2 ? 'rotate-180 text-[#911c27]' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="activeAccordion === 2" x-collapse x-cloak>
                    <div class="p-6 pt-0 text-gray-600 leading-relaxed border-t border-gray-100">
                        Kesinlikle. Tüm peluş oyuncaklarımız sağlığa tamamen zararsız, %100 pamuklu ve antialerjik dış yüzey malzemelerinden üretilmektedir. Ayrıca uluslararası EN71 oyuncak güvenliği standartlarına sahiptir. Çocuklarımızın sağlığı bizim birinci önceliğimizdir.
                    </div>
                </div>
            </div>

            <!-- Soru 3 -->
            <div class="border border-gray-200 rounded-2xl overflow-hidden bg-white shadow-sm hover:shadow-md transition-shadow">
                <button @click="activeAccordion = activeAccordion === 3 ? null : 3" class="w-full flex justify-between items-center p-6 text-left focus:outline-none">
                    <span class="text-lg font-bold text-gray-900" :class="activeAccordion === 3 ? 'text-[#911c27]' : ''">Satın aldığım ürünü iade veya değişim yapabilir miyim?</span>
                    <svg class="w-6 h-6 transform transition-transform duration-300 text-gray-500" :class="activeAccordion === 3 ? 'rotate-180 text-[#911c27]' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="activeAccordion === 3" x-collapse x-cloak>
                    <div class="p-6 pt-0 text-gray-600 leading-relaxed border-t border-gray-100">
                        Evet, siparişinizi teslim aldığınız tarihten itibaren 14 gün içerisinde kullanılmamış ve orijinal ambalajı bozulmamış olmak kaydıyla iade veya değişim talebinde bulunabilirsiniz. İade işlemleri için müşteri hizmetlerimizle iletişime geçmeniz yeterlidir.
                    </div>
                </div>
            </div>
            
            <!-- Soru 4 -->
            <div class="border border-gray-200 rounded-2xl overflow-hidden bg-white shadow-sm hover:shadow-md transition-shadow">
                <button @click="activeAccordion = activeAccordion === 4 ? null : 4" class="w-full flex justify-between items-center p-6 text-left focus:outline-none">
                    <span class="text-lg font-bold text-gray-900" :class="activeAccordion === 4 ? 'text-[#911c27]' : ''">Ürünlerde kişiselleştirme (isim yazdırma vb.) yapıyor musunuz?</span>
                    <svg class="w-6 h-6 transform transition-transform duration-300 text-gray-500" :class="activeAccordion === 4 ? 'rotate-180 text-[#911c27]' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="activeAccordion === 4" x-collapse x-cloak>
                    <div class="p-6 pt-0 text-gray-600 leading-relaxed border-t border-gray-100">
                        Bazı özel koleksiyon ürünlerimizde (örneğin Mezuniyet Ayıcığı) isim veya kısa mesaj işleme gibi kişiselleştirme seçenekleri sunmaktayız. İlgili ürünün detay sayfasından kişiselleştirme seçeneklerini görebilir ve siparişinize ekleyebilirsiniz.
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
