<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new
#[Layout('components.layouts.frontend-inside')]
class extends Component {
    //
}; ?>

<div class="bg-white text-gray-900 min-h-screen font-sans selection:bg-[#911c27] selection:text-white">
    
    <!-- Dev Parallax Hero -->
    <div class="relative h-screen flex items-center justify-center overflow-hidden">
        <!-- Parallax Arka Plan (bg-fixed) -->
        <div class="absolute inset-0 bg-[url('/images/instagramResimleri/premium-hediye-1.jpg')] bg-cover bg-center bg-fixed bg-no-repeat opacity-20"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-white/90 via-white/50 to-white"></div>
        
        <div class="relative z-10 text-center px-4 max-w-5xl mx-auto transform translate-y-10" x-data x-init="$el.classList.add('animate-fade-in-up')">
            <h1 class="text-sm md:text-lg font-bold tracking-[0.3em] uppercase text-[#911c27] mb-6 drop-shadow-sm">Gerçek Bir Hikaye</h1>
            <h2 class="text-5xl md:text-7xl lg:text-8xl font-black mb-8 tracking-tighter drop-shadow-sm leading-none text-gray-900">Biz Sadece <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-[#911c27]">Oyuncak</span> Yapmıyoruz.</h2>
            <p class="text-xl md:text-2xl text-gray-600 font-light max-w-2xl mx-auto drop-shadow-sm">
                Çocukların rüyalarını şekillendiriyor, uykularına eşlik eden en sadık dostları tasarlıyoruz.
            </p>
        </div>
        
        <!-- Scroll Yönlendirici -->
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 flex flex-col items-center animate-bounce opacity-70">
            <span class="text-xs uppercase tracking-widest mb-2 font-bold text-[#911c27]">Hikayeyi Keşfet</span>
            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
        </div>
    </div>

    <!-- Sticky Hikaye Anlatımı Bölümü -->
    <div class="relative bg-white py-24 md:py-48">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row items-start gap-16 lg:gap-24 relative">
                
                <!-- Sol Taraf: Yapışkan (Sticky) Resim Alanı -->
                <div class="lg:w-1/2 lg:sticky lg:top-32 h-[50vh] lg:h-[70vh] rounded-[40px] overflow-hidden w-full relative group shadow-2xl">
                    <img src="/images/instagramResimleri/pilot-ayicik-onden.jpg" class="w-full h-full object-cover transform scale-105 group-hover:scale-100 transition-transform duration-1000 ease-out" alt="Kaptan Iku Atölyede">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/80 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-10 left-10 right-10">
                        <div class="text-red-400 font-bold tracking-widest uppercase text-sm mb-2 drop-shadow-md">Toy Couture</div>
                        <h3 class="text-3xl font-bold text-white drop-shadow-lg">Kişiye Özel Tasarım</h3>
                    </div>
                </div>

                <!-- Sağ Taraf: Kayan (Scrolling) Metinler -->
                <div class="lg:w-1/2 pt-10 lg:pt-0 space-y-32 lg:pb-[30vh]">
                    
                    <div class="space-y-6">
                        <h3 class="text-4xl font-black text-gray-900">Oyuncak Modası</h3>
                        <div class="w-12 h-1 bg-[#911c27]"></div>
                        <p class="text-xl text-gray-600 leading-relaxed font-light">
                            Seri üretimden uzak, tamamen "Character Design" ve "Toy Couture" vizyonuyla; hayallerinizi kumaşa, dikişe ve yumuşacık bir karaktere dönüştürüyoruz. Sadece bir oyuncak değil, size özel tasarlanmış benzersiz bir koleksiyon parçası üretiyoruz.
                        </p>
                    </div>

                    <div class="space-y-6">
                        <h3 class="text-4xl font-black text-gray-900">Randevu İle Özel İlgi</h3>
                        <div class="w-12 h-1 bg-[#911c27]"></div>
                        <p class="text-xl text-gray-600 leading-relaxed font-light">
                            Her tasarımımız kendi içinde eşsizdir. Bu yüzden siparişlerimizi randevu usulü alıyor, her bir karakter üzerinde titizlikle çalışarak ona kendi hikayesini katıyoruz. Hediye ve özel koleksiyonlar için doğru adrestesiniz.
                        </p>
                    </div>

                    <div class="space-y-6">
                        <h3 class="text-4xl font-black text-gray-900">Fabrikasyon Değil, Kalpten</h3>
                        <div class="w-12 h-1 bg-[#911c27]"></div>
                        <p class="text-xl text-gray-600 leading-relaxed font-light">
                            Büyüdük, kocaman bir marka olduk ama o ilk günkü dikiş makinesinin başındaki heyecanı hiç kaybetmedik. Makinelerin değil, hala ustalarımızın ellerinden çıkan benzersiz karakterler üretiyoruz.
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- İstatistikler Bölümü -->
    @include('livewire.components.ecommerce-stats')

    <!-- Parallax Ara Geçiş Görseli -->
    <div class="relative w-full h-[60vh] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 bg-[url('/images/instagramResimleri/premium-hediye-2.jpg')] bg-cover bg-center bg-fixed bg-no-repeat opacity-40"></div>
        <div class="absolute inset-0 bg-white/60 backdrop-blur-sm"></div>
        <div class="relative z-10 text-center max-w-4xl px-4">
            <h2 class="text-4xl md:text-6xl font-black text-gray-900 mb-6 leading-tight drop-shadow-sm">Yumuşaklığın <br><span class="text-[#911c27]">Bilimi</span></h2>
            <p class="text-xl text-gray-700 font-medium">Sadece anti-alerjik ve sertifikalı materyaller kullanarak, çocukların sağlığını en az ebeveynleri kadar düşünüyoruz.</p>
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
</div>
