<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new
#[Layout('components.layouts.frontend-inside')]
class extends Component {
    //
}; ?>

<div class="bg-gray-100 min-h-screen text-gray-900 font-sans">
    
    <!-- Hero Bölümü -->
    <div class="relative h-[60vh] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 bg-white/50 backdrop-blur-3xl z-10"></div>
        <div class="absolute inset-0 bg-[url('/images/instagramResimleri/iku-marka-yuzu-2.jpg')] bg-cover bg-center bg-fixed opacity-40"></div>
        
        <div class="relative z-20 text-center px-4" x-data x-init="$el.classList.add('animate-fade-in-up')">
            <h1 class="text-sm md:text-lg text-[#911c27] font-bold tracking-[0.3em] uppercase mb-6 bg-white/80 inline-block px-4 py-1 rounded-full backdrop-blur-md">Sihirli Eller</h1>
            <h2 class="text-5xl md:text-7xl lg:text-8xl font-black mb-8 tracking-tighter leading-none drop-shadow-xl text-gray-900">
                Iku Toys <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-[#911c27] to-red-500">Ailesiyle</span> Tanışın
            </h2>
        </div>
    </div>

    <!-- Dev Paralaks Ekip Portreleri -->
    <div class="max-w-[100rem] mx-auto px-4 sm:px-6 lg:px-8 -mt-20 relative z-30 pb-32">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16">
            
            <!-- Üye 1 (Sola Dayalı) -->
            <div class="group cursor-pointer">
                <div class="relative h-[70vh] md:h-[90vh] rounded-[40px] overflow-hidden shadow-2xl mb-8 group-hover:shadow-[0_30px_60px_rgba(145,28,39,0.3)] transition-all duration-700">
                    <div class="absolute inset-0 bg-[url('/images/instagramResimleri/iku-marka-yuzu-2.jpg')] bg-cover bg-center bg-fixed group-hover:scale-110 transition-transform duration-[10s] ease-out"></div>
                    <!-- Karartma -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#911c27]/90 via-black/40 to-transparent opacity-80 group-hover:opacity-90 transition-opacity duration-500"></div>
                    
                    <div class="absolute bottom-0 left-0 w-full p-12 translate-y-8 group-hover:translate-y-0 transition-transform duration-500">
                        <div class="w-16 h-1 bg-red-400 mb-6 group-hover:w-32 transition-all duration-500"></div>
                        <h3 class="text-5xl font-black text-white mb-2 drop-shadow-lg">Elif Yılmaz</h3>
                        <p class="text-red-200 font-bold text-xl tracking-widest uppercase mb-4 drop-shadow-md">Kurucu & Baş Tasarımcı</p>
                        
                        <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100 h-0 group-hover:h-auto overflow-hidden">
                            <p class="text-gray-100 text-lg leading-relaxed mb-6 font-light">
                                İki çocuk annesi olan Elif, kendi çocukları için sağlıklı oyuncak arayışını kocaman bir markaya dönüştürdü. O, her bir oyuncağa önce bir anne gözüyle bakar.
                            </p>
                            <div class="flex space-x-4">
                                <a href="#" class="w-12 h-12 bg-white/20 backdrop-blur rounded-full flex items-center justify-center text-white hover:bg-[#911c27] hover:text-white transition-colors"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Üye 2 (Aşağıdan Başlayan Parallax) -->
            <div class="group cursor-pointer md:mt-32">
                <div class="relative h-[70vh] md:h-[90vh] rounded-[40px] overflow-hidden shadow-2xl mb-8 group-hover:shadow-[0_30px_60px_rgba(145,28,39,0.3)] transition-all duration-700">
                    <div class="absolute inset-0 bg-[url('/images/instagramResimleri/iku-marka-yuzu-2.jpg')] bg-cover bg-center bg-fixed group-hover:scale-110 transition-transform duration-[10s] ease-out"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent opacity-80 group-hover:opacity-95 transition-opacity duration-500"></div>
                    
                    <div class="absolute bottom-0 left-0 w-full p-12 translate-y-8 group-hover:translate-y-0 transition-transform duration-500">
                        <div class="w-16 h-1 bg-[#911c27] mb-6 group-hover:w-32 transition-all duration-500"></div>
                        <h3 class="text-5xl font-black text-white mb-2 drop-shadow-lg">Ahmet Demir</h3>
                        <p class="text-[#911c27] font-bold text-xl tracking-widest uppercase mb-4 drop-shadow-md">Üretim & Atölye Şefi</p>
                        
                        <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100 h-0 group-hover:h-auto overflow-hidden">
                            <p class="text-gray-100 text-lg leading-relaxed mb-6 font-light">
                                20 yıllık tekstil tecrübesiyle, çizim kağıdındaki hayalleri en yumuşak formlarda gerçeğe dönüştüren altın eller. Kumaşların dilinden en iyi o anlar.
                            </p>
                            <div class="flex space-x-4">
                                <a href="#" class="w-12 h-12 bg-white/20 backdrop-blur rounded-full flex items-center justify-center text-white hover:bg-[#911c27] hover:text-white transition-colors"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Üye 3 (Sola Dayalı) -->
            <div class="group cursor-pointer">
                <div class="relative h-[70vh] md:h-[90vh] rounded-[40px] overflow-hidden shadow-2xl mb-8 group-hover:shadow-[0_30px_60px_rgba(145,28,39,0.3)] transition-all duration-700">
                    <div class="absolute inset-0 bg-[url('/images/instagramResimleri/iku-marka-yuzu-2.jpg')] bg-cover bg-center bg-fixed group-hover:scale-110 transition-transform duration-[10s] ease-out"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent opacity-80 group-hover:opacity-95 transition-opacity duration-500"></div>
                    
                    <div class="absolute bottom-0 left-0 w-full p-12 translate-y-8 group-hover:translate-y-0 transition-transform duration-500">
                        <div class="w-16 h-1 bg-[#911c27] mb-6 group-hover:w-32 transition-all duration-500"></div>
                        <h3 class="text-5xl font-black text-white mb-2 drop-shadow-lg">Zeynep Kaya</h3>
                        <p class="text-[#911c27] font-bold text-xl tracking-widest uppercase mb-4 drop-shadow-md">Kalite Kontrol Uzmanı</p>
                        
                        <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100 h-0 group-hover:h-auto overflow-hidden">
                            <p class="text-gray-100 text-lg leading-relaxed mb-6 font-light">
                                Atölyeden çıkan hiçbir oyuncak, Zeynep'in meşhur sarılma ve güvenlik testlerinden geçmeden mağazaya ulaşamaz.
                            </p>
                            <div class="flex space-x-4">
                                <a href="#" class="w-12 h-12 bg-white/20 backdrop-blur rounded-full flex items-center justify-center text-white hover:bg-[#911c27] hover:text-white transition-colors"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Üye 4 (Maskot - Sağda) -->
            <div class="group cursor-pointer md:mt-32">
                <div class="relative h-[70vh] md:h-[90vh] rounded-[40px] overflow-hidden shadow-2xl mb-8 group-hover:shadow-[0_30px_60px_rgba(145,28,39,0.3)] transition-all duration-700">
                    <div class="absolute inset-0 bg-[url('/images/instagramResimleri/iku-marka-yuzu-2.jpg')] bg-cover bg-center bg-fixed group-hover:scale-110 transition-transform duration-[10s] ease-out"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-[#911c27]/90 via-black/40 to-transparent opacity-80 group-hover:opacity-95 transition-opacity duration-500"></div>
                    
                    <div class="absolute bottom-0 left-0 w-full p-12 translate-y-8 group-hover:translate-y-0 transition-transform duration-500">
                        <div class="w-16 h-1 bg-red-400 mb-6 group-hover:w-32 transition-all duration-500"></div>
                        <h3 class="text-5xl font-black text-white mb-2 drop-shadow-lg">Kaptan Iku</h3>
                        <p class="text-red-200 font-bold text-xl tracking-widest uppercase mb-4 drop-shadow-md">Marka Yüzü & Maskot</p>
                        
                        <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100 h-0 group-hover:h-auto overflow-hidden">
                            <p class="text-gray-100 text-lg leading-relaxed mb-6 font-light">
                                Sadece bir oyuncak değil, Iku Toys ruhunun ta kendisi. En büyük hobisi yeni kumaşlara sımsıkı sarılmak!
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .animate-fade-in-up {
        animation: fadeInUp 1s ease-out forwards;
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
