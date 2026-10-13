@php
$testimonials = \App\Models\Testimonial::where('is_active', true)
    ->latest()
    ->get()
    ->map(function($t) {
        return [
            'image' => $t->image ?? '/images/instagramResimleri/feedback_1.png',
            'initial' => mb_substr($t->name, 0, 1),
            'name' => $t->name,
            'handle' => $t->title ?? '',
        ];
    });
@endphp


<section class="py-24 overflow-hidden relative">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-[#911c27] font-bold tracking-wide uppercase text-sm mb-3">Sizden Gelenler</h2>
            <h3 class="text-3xl md:text-5xl font-extrabold text-gray-900 mb-6 tracking-tight">Mutluluğunuzu Paylaşıyoruz</h3>
            <p class="text-lg text-gray-600">Bizi tercih ettiğiniz ve bu güzel anıları bizimle paylaştığınız için teşekkür ederiz.</p>
        </div>

        <div class="relative group px-0 md:px-12" x-data="initSwiper()">
            <!-- Swiper Main Container -->
            <div class="swiper testimonialsSwiper !pb-16">
                <div class="swiper-wrapper">
                    @foreach($testimonials as $testimonial)
                    <div class="swiper-slide px-2 md:px-0 flex justify-center">
                        <!-- Instagram Story tarzı 9:16 oranında tam boy resim kartı -->
                        <div class="relative w-full max-w-[340px] aspect-[9/16] rounded-[2rem] overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.12)] hover:shadow-[0_15px_40px_rgb(0,0,0,0.2)] hover:-translate-y-2 transition-all duration-500 group/card bg-black border border-gray-100">
                            
                            <!-- Arka plan bulanık efekt (Farklı boyutlu resimlerde boşlukları şık doldurur) -->
                            <img src="{{ $testimonial['image'] }}" class="absolute inset-0 w-full h-full object-cover opacity-40 blur-xl scale-110 pointer-events-none" alt="">
                            
                            <!-- Ana Fotoğraf (Asla kırpılmaz) -->
                            <img src="{{ $testimonial['image'] }}" alt="Müşteri fotoğrafı" class="relative z-10 w-full h-full object-contain group-hover/card:scale-105 transition-transform duration-700">
                            
                            <!-- Alt kısımdaki isim / kullanıcı adı alanı (Glassmorphism) -->
                            <div class="absolute z-20 inset-x-0 bottom-0 bg-gradient-to-t from-black/95 via-black/50 to-transparent p-6 pt-24 text-white opacity-90 group-hover/card:opacity-100 transition-opacity duration-300">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center font-bold text-white border border-white/30 shadow-sm">
                                        {{ $testimonial['initial'] }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-white drop-shadow-md">{{ $testimonial['name'] }}</p>
                                        @if($testimonial['handle'])
                                        <p class="text-xs text-white/90 drop-shadow-md font-medium tracking-wide">{{ $testimonial['handle'] }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <!-- Pagination -->
                <div class="swiper-pagination !bottom-0"></div>
            </div>

            <!-- Custom Navigation Buttons -->
            <div class="swiper-button-prev !hidden md:!flex !w-14 !h-14 !bg-white/95 !backdrop-blur-sm !rounded-full !text-[#911c27] !shadow-[0_8px_30px_rgb(0,0,0,0.12)] hover:!scale-110 hover:!bg-[#911c27] hover:!text-white transition-all duration-300 border border-gray-100 !-left-2 after:!text-xl"></div>
            <div class="swiper-button-next !hidden md:!flex !w-14 !h-14 !bg-white/95 !backdrop-blur-sm !rounded-full !text-[#911c27] !shadow-[0_8px_30px_rgb(0,0,0,0.12)] hover:!scale-110 hover:!bg-[#911c27] hover:!text-white transition-all duration-300 border border-gray-100 !-right-2 after:!text-xl"></div>
        </div>
    </div>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('initSwiper', () => ({
                init() {
                    new Swiper('.testimonialsSwiper', {
                        slidesPerView: 1.2,
                        centeredSlides: true,
                        spaceBetween: 20,
                        loop: true,
                        speed: 800,
                        grabCursor: true,
                        autoplay: {
                            delay: 3000,
                            disableOnInteraction: false,
                        },
                        pagination: {
                            el: ".swiper-pagination",
                            clickable: true,
                        },
                        navigation: {
                            nextEl: ".swiper-button-next",
                            prevEl: ".swiper-button-prev",
                        },
                        breakpoints: {
                            640: {
                                slidesPerView: 2,
                                centeredSlides: false,
                                spaceBetween: 24,
                            },
                            1024: {
                                slidesPerView: 3,
                                centeredSlides: false,
                                spaceBetween: 30,
                            },
                            1400: {
                                slidesPerView: 4,
                                centeredSlides: false,
                                spaceBetween: 40,
                            }
                        }
                    });
                }
            }))
        })
    </script>
    
    <style>
        .swiper-pagination-bullet {
            background-color: #d1d5db;
            opacity: 1;
            width: 10px;
            height: 10px;
            transition: all 0.3s;
        }
        .swiper-pagination-bullet-active {
            background-color: #911c27;
            width: 24px;
            border-radius: 99px;
        }
    </style>
</section>
