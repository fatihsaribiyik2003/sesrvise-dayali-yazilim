

<section class="relative w-full min-h-screen flex items-center overflow-hidden pt-[72px]">
    
    <!-- Background Decor -->
    <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-[#911c27] opacity-5 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute bottom-[-10%] right-[30%] w-[30%] h-[30%] bg-[#911c27] opacity-5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="w-full max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex flex-col lg:flex-row items-center justify-between h-full min-h-[calc(100vh-72px)] py-8 lg:py-0">
        
        <!-- Left Side: Text Content -->
        <div class="w-full lg:w-[45%] flex flex-col justify-center lg:pr-8 z-20">
            
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-red-50 border border-red-100 text-[#911c27] font-semibold text-sm mb-6 w-max shadow-sm">
                <span class="w-2 h-2 rounded-full bg-[#911c27] animate-pulse"></span>
                Yeni Koleksiyon Yayında
            </div>

            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold leading-[1.15] mb-4 text-gray-900 tracking-tight">
                {{ explode(' | ', config('company.slogan.main'))[0] }} <br/>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#911c27] to-[#d62839]">
                    {{ explode(' | ', config('company.slogan.main'))[1] ?? 'Character Design' }}
                </span><br/>
                {{ explode(' | ', config('company.slogan.main'))[2] ?? 'Textile' }}
            </h1>
            
            <p class="text-base sm:text-lg text-gray-600 mb-8 max-w-xl leading-relaxed">
                {{ config('company.slogan.sub') }}
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('products') }}".hover class="group inline-flex items-center justify-center px-6 py-3.5 bg-[#911c27] text-white font-bold rounded-2xl transition-all duration-300 shadow-[0_8px_30px_rgb(145,28,39,0.25)] hover:shadow-[0_12px_40px_rgb(145,28,39,0.4)] hover:-translate-y-1">
                    Koleksiyonu İncele
                    <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>

            </div>
            
            <!-- Trust badges / Stats -->
            <div class="mt-10 pt-6 border-t border-gray-200/80 flex items-center gap-6 sm:gap-8">
                <div>
                    <p class="text-2xl font-black text-gray-900 tracking-tight">100%</p>
                    <p class="text-xs text-gray-500 font-semibold mt-1">El Yapımı</p>
                </div>
                <div class="w-px h-10 bg-gray-200"></div>
                <div>
                    <p class="text-2xl font-black text-gray-900 tracking-tight">Özel</p>
                    <p class="text-xs text-gray-500 font-semibold mt-1">Tasarımlar</p>
                </div>
                <div class="w-px h-10 bg-gray-200"></div>
                <div>
                    <div class="flex items-center gap-1.5 mb-1.5 text-green-600">
                        <svg class="w-6 h-6 drop-shadow-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <span class="text-xl font-black text-gray-900 tracking-tight">Güvenilir</span>
                    </div>
                    <p class="text-xs text-gray-500 font-semibold">Iku Güvencesiyle</p>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-[50%] h-[400px] sm:h-[480px] lg:h-[540px] xl:h-[620px] mt-6 lg:mt-0 mb-8 lg:mb-12 relative z-10">
            <div class="relative w-full h-full rounded-[2rem] lg:rounded-l-[3.5rem] rounded-r-[2rem] overflow-hidden border-4 border-white/50">
                <img src="/images/instagramResimleri/iku-marka-yuzu.jpg" alt="IkuToys Marka Yüzü" class="w-full h-full object-cover object-[center_20%] hover:scale-105 transition-transform duration-1000 ease-in-out">
                
                <!-- Bottom gradient for elegance -->
                <div class="absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-black/60 to-transparent pointer-events-none"></div>
                

            </div>
        </div>

    </div>
</section>


