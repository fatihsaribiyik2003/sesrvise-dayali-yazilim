
<div>

<section 
    class="bg-white py-20"
    x-data="{
        activeSlide: 1,
        totalSlides: 4,
        slidesPerView: 1,
        updateSlidesPerView() {
            this.slidesPerView = window.innerWidth >= 1024 ? 2 : 1;
        },
        get slidePercentage() {
            return 100 / this.slidesPerView;
        },
        get maxSlide() {
            return this.totalSlides - this.slidesPerView + 1;
        },
        next() {
            this.activeSlide = this.activeSlide === this.maxSlide ? 1 : this.activeSlide + 1;
        },
        prev() {
            this.activeSlide = this.activeSlide === 1 ? this.maxSlide : this.activeSlide + 1;
        },
        goTo(slide) {
            this.activeSlide = slide;
        }
    }"
    x-init="updateSlidesPerView()"
    @resize.window.debounce.300="updateSlidesPerView()"
>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <!-- YENİ GÜNCELLEME: Metin rengi siyaha (text-gray-900) ve vurgu rengi altına (text-[#B8860B]) döndü -->
        <h4 class="text-4xl md:text-5xl text-gray-900 text-center font-extrabold uppercase leading-tight">
            <span class="text-[#B8860B] opacity-100">NEDEN </span>BİZE KATILMALISIN?
        </h4>

        <div class="mt-10 md:mt-16 relative">
            
            <div class="overflow-hidden">
                
                <div 
                    class="flex transition-transform duration-500 ease-in-out" 
                    x-bind:style="`transform: translateX(-${(activeSlide - 1) * slidePercentage}%)`"
                >

                    <!-- Kart 1: Ziyaretçi -->
                    <div class="w-full lg:w-1/2 flex-shrink-0 px-2">
                        <!-- YENİ GÜNCELLEME: Kart arka planı bg-gray-100 oldu, metin renkleri koyulaştı -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[400px] lg:h-[370px] p-8 md:p-10 bg-gray-100 rounded-xl gap-6">
                            <div class="flex flex-col items-start gap-6">
                                <h6 class="font-bold text-gray-900 text-3xl">ZİYARETÇİ</h6>
                                <p class="text-gray-700 text-xl font-normal h-28">
                                    İstanbul'da, alanının uzmanlarından oluşan geniş bir kitleyi bir araya gelin.
                                </p>
                                <a href="https://takeoffistanbul.com/tr/hakkimizda/" target="_blank" class="button hidden lg:flex">
                                        <span class="button_lg">
                                            <span class="button_sl"></span>
                                            <span class="button_text">İncele</span>
                                        </span>
                                </a>
                            </div>
                            <div class="flex justify-end items-center order-first lg:order-last">
                                <img src="https://images.unsplash.com/photo-1758270705290-62b6294dd044?auto=format&fit=crop&fm=jpg&q=80&w=1600" alt="Dijital sinif" class="max-w-full max-h-full object-contain rounded-md" loading="lazy">
                            </div>
                            <a href="https://takeoffistanbul.com/tr/hakkimizda/" target="_blank" class="button flex lg:hidden w-full mt-auto">
                                <span class="button_lg">
                                    <span class="button_sl"></span>
                                    <span class="button_text">İncele</span>
                                </span>
                            </a>
                        </div>
                    </div>

                    <!-- Kart 2: Girişim -->
                    <div class="w-full lg:w-1/2 flex-shrink-0 px-2">
                        <!-- YENİ GÜNCELLEME: Kart arka planı bg-gray-100 oldu, metin renkleri koyulaştı -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[400px] lg:h-[370px] p-8 md:p-10 bg-gray-100 rounded-xl gap-6">
                            <div class="flex flex-col items-start gap-6">
                                <h6 class="font-bold text-gray-900 text-3xl">GİRİŞİM</h6>
                                <p class="text-gray-700 text-xl font-normal h-28">
                                    Parlak fikirlerde olası işbirlikleri ve yatırım fırsatları için ulusal ve uluslararası girişimleri keşfedin.
                                </p>
                                <a href="https://takeoffistanbul.com/tr/startuplar/" target="_blank" class="button hidden lg:flex">
                                        <span class="button_lg">
                                            <span class="button_sl"></span>
                                            <span class="button_text">Keşfet</span>
                                        </span>
                                </a>
                            </div>
                            <div class="flex justify-end items-center order-first lg:order-last">
                                <img src="https://images.unsplash.com/photo-1556565681-67b9cd907d20?auto=format&fit=crop&fm=jpg&q=80&w=1600" alt="Grup calismasi" class="max-w-full max-h-full object-contain rounded-md" loading="lazy">
                            </div>
                            <a href="https://takeoffistanbul.com/tr/startuplar/" target="_blank" class="button flex lg:hidden w-full mt-auto">
                                <span class="button_lg">
                                    <span class="button_sl"></span>
                                    <span class="button_text">Keşfet</span>
                                </span>
                            </a>
                        </div>
                    </div>

                    <!-- Kart 3: Partner -->
                    <div class="w-full lg:w-1/2 flex-shrink-0 px-2">
                        <!-- YENİ GÜNCELLEME: Kart arka planı bg-gray-100 oldu, metin renkleri koyulaştı -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[400px] lg:h-[370px] p-8 md:p-10 bg-gray-100 rounded-xl gap-6">
                            <div class="flex flex-col items-start gap-6">
                                <h6 class="font-bold text-gray-900 text-3xl">PARTNER</h6>
                                <p class="text-gray-700 text-xl font-normal h-28">
                                    Birlikte daha büyük bir etki yaratmak için partnerimiz olun.
                                </p>
                                <a href="https://takeoffistanbul.com/tr/paydaslar/" target="_blank" class="button hidden lg:flex">
                                        <span class="button_lg">
                                            <span class="button_sl"></span>
                                            <span class="button_text">İncele</span>
                                        </span>
                                </a>
                            </div>
                            <div class="flex justify-end items-center order-first lg:order-last">
                                <img src="https://images.unsplash.com/photo-1758270705290-62b6294dd044?auto=format&fit=crop&fm=jpg&q=80&w=1600" alt="Uzaktan ogrenme" class="max-w-full max-h-full object-contain rounded-md" loading="lazy">
                            </div>
                            <a href="https://takeoffistanbul.com/tr/paydaslar/" target="_blank" class="button flex lg:hidden w-full mt-auto">
                                <span class="button_lg">
                                    <span class="button_sl"></span>
                                    <span class="button_text">İncele</span>
                                </span>
                            </a>
                        </div>
                    </div>

                    <!-- Kart 4: Yatırımcı -->
                    <div class="w-full lg:w-1/2 flex-shrink-0 px-2">
                        <!-- YENİ GÜNCELLEME: Kart arka planı bg-gray-100 oldu, metin renkleri koyulaştı -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[400px] lg:h-[370px] p-8 md:p-10 bg-gray-100 rounded-xl gap-6">
                            <div class="flex flex-col items-start gap-6">
                                <h6 class="font-bold text-gray-900 text-3xl">YATIRIMCI</h6>
                                <p class="text-gray-700 text-xl font-normal h-28">
                                    Take Off, dünyanın dört bir yanından en parlak girişimleri, yatırımcıları ve ekosistem liderlerini aynı sahnede buluşturur.
                                </p>
                                <a href="/tr/olanaklar/d/yatirimci/" target="_blank" class="button hidden lg:flex">
                                        <span class="button_lg">
                                            <span class="button_sl"></span>
                                            <span class="button_text">Yatırımcı Olarak Katılın</span>
                                        </span>
                                </a>
                            </div>
                            <div class="flex justify-end items-center order-first lg:order-last">
                                <img src="https://images.unsplash.com/photo-1556565681-67b9cd907d20?auto=format&fit=crop&fm=jpg&q=80&w=1600" alt="Atolye ve proje" class="max-w-full max-h-full object-contain rounded-md" loading="lazy">
                            </div>
                            <a href="/tr/olanaklar/d/yatirimci/" target="_blank" class="button flex lg:hidden w-full mt-auto">
                                <span class="button_lg">
                                    <span class="button_sl"></span>
                                    <span class="button_text">Yatırımcı Olarak Katılın</span>
                                </span>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            <!-- YENİ GÜNCELLEME: Ok butonları koyu/opak hale getirildi -->
            <button 
                @click="prev()"
                class="absolute top-1/2 -left-4 -translate-y-1/2 bg-gray-800/10 text-gray-800 p-3 rounded-full hover:bg-gray-800/20 transition z-10 hidden md:block">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </button>
            <button 
                @click="next()"
                class="absolute top-1/2 -right-4 -translate-y-1/2 bg-gray-800/10 text-gray-800 p-3 rounded-full hover:bg-gray-800/20 transition z-10 hidden md:block">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </button>

            <!-- YENİ GÜNCELLEME: Aktif nokta altın (#B8860B) oldu, inaktif nokta daha açık gri (#bg-gray-300) oldu -->
            <div class="flex justify-center gap-3 mt-8">
                <template x-for="i in maxSlide" :key="i">
                    <button 
                        @click="goTo(i)"
                        class="w-3 h-3 rounded-full transition-colors"
                        :class="{'bg-[#B8860B]': activeSlide === i, 'bg-gray-300 hover:bg-gray-400': activeSlide !== i}">
                    </button>
                </template>
            </div>
            
        </div>
    </div>
</section>

</div>


