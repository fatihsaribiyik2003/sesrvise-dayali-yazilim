<section class="relative w-full bg-corp-red text-white flex flex-col lg:flex-row overflow-hidden my-16">
    <!-- Image Side -->
    <div class="lg:w-5/12 relative min-h-[400px] lg:min-h-full">
        <img src="{{ asset('images/instagramResimleri/yeniden-baslamak.jpg') }}" alt="ikuToys Başarı" class="absolute inset-0 w-full h-full object-cover" />
        <!-- Gradient Overlay to blend with red background smoothly -->
        <div class="absolute inset-0 bg-gradient-to-r from-transparent to-corp-red hidden lg:block"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-transparent to-corp-red lg:hidden"></div>
    </div>

    <!-- Content Side -->
    <div class="lg:w-7/12 p-8 lg:p-16 flex flex-col justify-center">
        
        <div class="flex items-center gap-2 mb-6">
            <span class="w-12 h-[2px] bg-white/50"></span>
            <span class="text-sm font-semibold tracking-wider uppercase text-white/80">Küçük Mucizeler, Büyük Mutluluklar</span>
        </div>

        <h2 class="text-3xl lg:text-4xl font-serif font-bold mb-10 leading-tight">
            Mutluluğun en tatlı haliyle<br/> her geçen gün büyüyoruz.
        </h2>
        
        <div class="grid grid-cols-2 gap-4 lg:gap-6" x-data="counterStats()">
            <!-- Stat 1 -->
            <div class="bg-white/10 p-6 rounded-lg text-center backdrop-blur-sm border border-white/20 transition duration-300 hover:bg-white/20 hover:-translate-y-1">
                <div class="flex justify-center mb-4">
                    <svg class="w-10 h-10 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <div class="text-4xl lg:text-5xl font-bold font-sans mb-2"><span x-text="sales">0</span>+</div>
                <div class="text-sm font-light text-white/80">Teslim Edilen Sipariş</div>
            </div>
            
            <!-- Stat 2 -->
            <div class="bg-white/10 p-6 rounded-lg text-center backdrop-blur-sm border border-white/20 transition duration-300 hover:bg-white/20 hover:-translate-y-1">
                <div class="flex justify-center mb-4">
                    <svg class="w-10 h-10 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div class="text-4xl lg:text-5xl font-bold font-sans mb-2"><span x-text="companies">0</span>+</div>
                <div class="text-sm font-light text-white/80">Kurumsal Marka</div>
            </div>
            
            <!-- Stat 3 -->
            <div class="bg-white/10 p-6 rounded-lg text-center backdrop-blur-sm border border-white/20 transition duration-300 hover:bg-white/20 hover:-translate-y-1">
                <div class="flex justify-center mb-4">
                    <svg class="w-10 h-10 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="text-4xl lg:text-5xl font-bold font-sans mb-2">%<span x-text="satisfaction">0</span></div>
                <div class="text-sm font-light text-white/80">Müşteri Memnuniyeti</div>
            </div>
            
            <!-- Stat 4 -->
            <div class="bg-white/10 p-6 rounded-lg text-center backdrop-blur-sm border border-white/20 transition duration-300 hover:bg-white/20 hover:-translate-y-1">
                <div class="flex justify-center mb-4">
                    <svg class="w-10 h-10 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                </div>
                <div class="text-4xl lg:text-5xl font-bold font-sans mb-2"><span x-text="designs">0</span>+</div>
                <div class="text-sm font-light text-white/80">Özel Tasarım Model</div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('counterStats', () => ({
                sales: 0,
                companies: 0,
                satisfaction: 0,
                designs: 0,
                hasRun: false,
                init() {
                    let observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            // Section görünür olduğunda ve daha önce çalışmadıysa
                            if (entry.isIntersecting && !this.hasRun) {
                                this.hasRun = true;
                                // Hedef rakamlar ve süre (ms)
                                this.animateCount('sales', 4500, 2500);
                                this.animateCount('companies', 24, 2500);
                                this.animateCount('satisfaction', 100, 2500);
                                this.animateCount('designs', 85, 2500);
                            }
                        });
                    }, { threshold: 0.3 }); // %30'u göründüğünde başla
                    
                    observer.observe(this.$el);
                },
                animateCount(prop, target, duration) {
                    let startTimestamp = null;
                    const step = (timestamp) => {
                        if (!startTimestamp) startTimestamp = timestamp;
                        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                        // Yavaşlayarak bitme animasyonu (easeOutQuart)
                        const easeProgress = 1 - Math.pow(1 - progress, 4);
                        this[prop] = Math.floor(easeProgress * target);
                        if (progress < 1) {
                            window.requestAnimationFrame(step);
                        } else {
                            this[prop] = target;
                        }
                    };
                    window.requestAnimationFrame(step);
                }
            }));
        });
    </script>
</section>
