<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.frontend')] class extends Component {
    public function with()
    {
        return [];
    }
};
?>

<div>
<div x-data="{ 
        view: 'slider',
        active: 0,
        modalOpen: false,
        videoSrc: '',
        bgColors: ['#031333', '#721031', '#1a425e', '#141825', '#1e2226'],
        currentBg: '#000',
        cardsVisible: false,
        isMobile: window.innerWidth < 1024,
        touchStartY: 0,
        touchEndY: 0,
        slides: [
            { title: 'Online Etkinlikler', desc: 'Markalara özel tasarlanan ve dijital ortamda geniş kitlelere ulaşan etkileyici etkinlik deneyimlerini, eğitmenleri, uzmanları ve katılımcıları aynı platformda buluşturan güçlü yayın altyapımızla yüksek etkileşimli online buluşmalar hâline getiriyoruz.', image: '{{ asset('events/img1.webp') }}', video: 'https://www.youtube.com/embed/GhHOw3NYLJE' },
            { title: 'Hürkuş ve Gökbey', desc: 'Hürkuş ve Gökbey’in hikâyesini çocuklarla buluşturan özel bir etkinlik hazırladık; milli havacılık gururumuzu eğlenceli ve ilham veren bir formatla sahneye taşıdık.', image: '{{ asset('events/img2.webp') }}', video: 'https://www.youtube.com/embed/mcN3hYdyMHo' },
            { title: 'Kiosk Çözümleri', desc: 'Etkinlik deneyimini hızlandıran, kullanıcı dostu ve etkileşimi artıran pratik kiosk teknolojileri sunuyoruz.Dokunmatik ekranlar, yönlendirme çözümleri ve özelleştirilebilir arayüzler ile ziyaretçilerinize modern, hızlı ve sorunsuz bir deneyim sağlıyoruz.', image: '{{ asset('events/img3.webp') }}', video: 'https://www.youtube.com/embed/lSweMu8KL1A' },
            { title: 'CO WORK', desc: 'CO-WORK yapısının tanıtım süreçlerini; video çekimleri, içerik üretimleri ve web ortamındaki sunumlarıyla destekleyerek modern ortak çalışma alanlarının daha geniş kitlelere ulaşmasına katkı sağlıyoruz.', image: '{{ asset('events/img4.webp') }}', video: 'https://www.youtube.com/watch?v=DL0mEPmFUfs&t=103s' },
            { title: 'Maket Yapımı', desc: 'Gerçekçi maket çalışmalarını detaylı biçimde ele alan özel video içerikleri hazırlıyor; süreçleri adım adım gösteren bu çekimlerle izleyicilere hem öğretici hem de ilham veren bir deneyim sunuyoruz.', image: '{{ asset('events/img5.webp') }}', video: 'https://www.youtube.com/embed/uvDhmxzMQoI' }
        ],
        isScrolling: false,
        init() {
            // Header, footer gizle ve body scroll kapat
            document.body.style.overflow = 'hidden';
            document.body.style.height = '100dvh';
            var h = document.querySelector('nav');
            if (h) h.style.display = 'none';
            var ft = document.querySelector('footer');
            if (ft) ft.style.display = 'none';
            this.updateBackground();
            this.$watch('active', () => this.updateBackground());
            
            window.addEventListener('resize', () => {
                this.isMobile = window.innerWidth < 1024;
            });

            document.addEventListener('wheel', (e) => this.handleWheel(e), { passive: false });
            
            this.$nextTick(() => {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            this.cardsVisible = true;
                        }
                    });
                }, { threshold: 0.4 });
                
                const target = document.getElementById('fan-out-section');
                if (target) observer.observe(target);
            });
        },
        goToContent() { 
            this.view = 'content'; 
            var h = document.querySelector('nav');
            if (h) {
                h.style.display = 'block';
                h.style.transition = 'none';
                h.style.transform = 'translateY(100vh)';
                setTimeout(() => {
                    h.style.transition = 'transform 0.7s ease-in-out';
                    h.style.transform = 'translateY(0)';
                }, 10);
            }
        },
        goToSlider() { 
            this.view = 'slider'; 
            var h = document.querySelector('nav');
            if (h) {
                h.style.transition = 'transform 0.7s ease-in-out';
                h.style.transform = 'translateY(100vh)';
                setTimeout(() => {
                    h.style.display = 'none';
                }, 700);
            }
        },
        updateBackground() { this.currentBg = this.bgColors[this.active % this.bgColors.length]; },
        openVideo(url) { this.videoSrc = url; this.modalOpen = true; },
        closeVideo() { this.modalOpen = false; this.videoSrc = ''; },
        
        next() { if (this.active < this.slides.length - 1) { this.active++; return true; } return false; },
        prev() { if (this.active > 0) { this.active--; return true; } return false; },
        
        handleTouchStart(e) {
            this.touchStartY = e.changedTouches[0].screenY;
        },
        handleTouchEnd(e) {
            if (this.modalOpen) return;
            this.touchEndY = e.changedTouches[0].screenY;
            this.handleGesture();
        },
        handleGesture() {
            const diff = this.touchStartY - this.touchEndY;
            
            if (this.view === 'content') {
                const contentContainer = document.getElementById('content-scroll-container');
                if (contentContainer && contentContainer.scrollTop <= 0 && diff < -50) {
                    this.goToSlider();
                }
                return;
            }

            if (Math.abs(diff) > 50) { 
                if (diff > 0) {
                    if (this.active < this.slides.length - 1) { this.next(); } else { this.goToContent(); }
                } else {
                    this.prev();
                }
            }
        },

        handleWheel(e) {
            if (this.modalOpen) return;
            if (this.view === 'content') {
                const contentContainer = document.getElementById('content-scroll-container');
                if (contentContainer && contentContainer.scrollTop === 0 && e.deltaY < 0) {
                    this.goToSlider();
                    e.preventDefault();
                }
                return; 
            }
            e.preventDefault(); 
            e.stopPropagation();
            if (this.isScrolling) return;

            if (e.deltaY > 0) {
                if (this.active < this.slides.length - 1) { this.next(); this.setScrollTimeout(); } 
                else { this.goToContent(); this.setScrollTimeout(); }
            } else if (e.deltaY < 0 && this.active > 0) {
                this.prev(); this.setScrollTimeout();
            }
        },
        setScrollTimeout() { this.isScrolling = true; setTimeout(() => this.isScrolling = false, 1000); },
        
        getCardStyle(index) {
            const diff = index - this.active;
            let style = { zIndex: 50 - Math.abs(diff), opacity: 1, transform: '', filter: '' };
            
            const xOffset = this.isMobile ? 40 : 120;
            const zOffset = this.isMobile ? 100 : 200; 
            const yOffset = this.isMobile ? 60 : 120; 

            if (diff === 0) { 
                style.transform = `scale(1)`; 
                style.filter = 'brightness(1)'; 
            } 
            else if (diff < 0) { 
                style.transform = `translate3d(0, ${-yOffset * Math.abs(diff)}px, ${-150 * Math.abs(diff)}px) scale(0.9)`; 
                style.opacity = Math.max(0.1, 1 - (Math.abs(diff) * 0.3)); 
                style.filter = 'blur(2px) brightness(0.5)'; 
            } 
            else { 
                style.transform = `translate3d(0, ${yOffset * Math.abs(diff)}px, ${-zOffset * Math.abs(diff)}px) scale(0.85)`; 
                style.opacity = Math.max(0, 1 - (Math.abs(diff) * 0.3)); 
                style.filter = 'blur(4px) brightness(0.4)'; 
            }
            return `z-index: ${style.zIndex}; opacity: ${style.opacity}; transform: ${style.transform}; filter: ${style.filter}; transition: all 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94);`;
        }

    }" 
    @touchstart="handleTouchStart($event)"
    @touchend="handleTouchEnd($event)"
    class="relative w-full h-[100dvh] overflow-hidden font-sans-body text-white"> 
    
    <!-- Ana Sayfaya Dön Butonu -->
    <a href="{{ route('home') }}" class="absolute top-6 left-6 z-[60] flex items-center justify-center w-12 h-12 rounded-full bg-white/10 backdrop-blur-md border border-white/20 hover:bg-white hover:text-black transition-all duration-300 group shadow-lg">
        <svg class="w-6 h-6 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
        </svg>
    </a>

    <div class="page-wrapper font-sans w-full h-full transition-transform duration-700 ease-in-out" 
         :style="view === 'content' ? 'transform: translateY(-100%)' : 'transform: translateY(0)'">  
        
        <div class="h-full w-full relative transition-colors duration-1000 ease-in-out bg-[#031333]" :style="`background-color: ${currentBg}`">
            <div class="w-full h-full flex flex-col lg:grid lg:grid-cols-12 relative z-10 pt-16 lg:pt-0">
                
                <div class="h-[45%] lg:h-full lg:col-span-5 flex flex-col justify-center px-6 lg:pl-24 lg:pr-10 relative z-20 order-1">
                    <div class="mb-4 lg:mb-6">
                        <h4 class="text-blue-400 font-bold tracking-[0.2em] uppercase text-xs lg:text-sm mb-2 flex items-center gap-3"><span class="w-8 h-[2px] bg-blue-400"></span>ÇÖZÜMLERİMİZ</h4>
                        <h1 class="text-4xl lg:text-7xl font-serif-display font-bold leading-tight text-transparent bg-clip-text bg-gradient-to-r from-white via-blue-100 to-blue-300">
                            Özel <br class="hidden lg:block"> Etkinlikler
                        </h1>
                    </div>
                    <div class="relative h-40 lg:h-40">
                        <template x-for="(slide, index) in slides" :key="index">
                            <div x-show="active === index" 
                                 x-transition:enter="transition ease-out duration-700 delay-100" 
                                 x-transition:enter-start="opacity-0 translate-y-4" 
                                 x-transition:enter-end="opacity-100 translate-y-0" 
                                 x-transition:leave="transition ease-in duration-300 absolute top-0 left-0" 
                                 x-transition:leave-start="opacity-100 translate-y-0" 
                                 x-transition:leave-end="opacity-0 -translate-y-4">
                                <h3 class="text-xl lg:text-2xl font-semibold text-white mb-2 lg:mb-3" x-text="slide.title"></h3>
                                <p class="text-blue-100 font-light leading-relaxed text-sm lg:text-lg line-clamp-4 lg:line-clamp-none" x-text="slide.desc"></p>
                            </div>
                        </template>
                    </div>
                    
                    <div class="flex lg:hidden gap-4 mt-4 z-50">
                        <button @click="prev()" class="p-3 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 active:bg-white/30 transition-all disabled:opacity-30" :disabled="active === 0">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                        </button>
                        <button @click="if(active < slides.length - 1) { next() } else { goToContent() }" class="p-3 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 active:bg-white/30 transition-all">
                             <svg x-show="active < slides.length - 1" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                             <svg x-show="active === slides.length - 1" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </button>
                    </div>

                </div>

                <div class="h-[55%] lg:h-full lg:col-span-7 relative scene-3d order-2">
                    <div class="bg-glow absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] lg:w-[800px] h-[300px] lg:h-[800px] rounded-full pointer-events-none z-0 blur-[80px] bg-blue-500/20"></div> 
                    <div class="w-full h-full flex justify-center items-center slider-3d-container lg:translate-x-[-2vw] perspective-[1000px]">
                        <template x-for="(slide, index) in slides" :key="index">
                            
                            <div class="slide-wrapper absolute w-[85%] h-[220px] lg:w-[650px] lg:h-auto lg:aspect-video origin-center transition-all duration-700" 
                                 :style="getCardStyle(index)">
                                 
                                 <div class="levitate-content relative group w-full h-full rounded-xl overflow-hidden border border-white/10 bg-[#1e293b]" :class="active === index ? 'is-active-levitating' : ''">
                                    <img :src="slide.image" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition duration-700 relative z-10">
                                    <div class="absolute inset-0 flex items-center justify-center z-30" x-show="active === index">
                                         <button @click="openVideo(slide.video)" class="w-12 h-12 lg:w-16 lg:h-16 rounded-full bg-blue-600/20 backdrop-blur-sm hover:bg-blue-600 flex items-center justify-center border border-white/20 transition-all duration-300 hover:scale-110 cursor-pointer"><svg class="w-5 h-5 lg:w-6 lg:h-6 text-white fill-current ml-1" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></button>
                                    </div>
                                </div>
                            </div>

                        </template>
                    </div>
                </div>
            </div>

            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-50 flex flex-col items-center cursor-pointer group hover:scale-105 transition-transform duration-300" @click="goToContent()">
                
                <div class="hidden lg:flex w-[28px] h-[46px] border-2 border-blue-300/50 rounded-full justify-center pt-2 bg-blue-900/20 backdrop-blur-sm">
                    <div class="w-1 h-2 bg-blue-400 rounded-full animate-wheel"></div>
                </div>
                
                <span class="mt-2 text-[9px] lg:text-[10px] tracking-[0.25em] font-bold uppercase text-blue-200 lg:block hidden">
                    Aşağı Kaydır
                </span>
                
                <span class="mt-3 text-[11px] tracking-[0.25em] font-extrabold uppercase text-white drop-shadow-[0_2px_2px_rgba(0,0,0,0.8)] lg:hidden block animate-pulse">
                    TIKLA & KEŞFET
                </span>
                <div class="flex flex-col items-center lg:hidden">
    
                <svg class="w-6 h-6 text-white animate-bounce mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </div>

            </div>
        </div>

        <div id="content-scroll-container" class="h-full w-full bg-gradient-to-r from-[#15437a] to-[#3b93d3] overflow-y-auto custom-scrollbar relative">
             
             
             <div class="max-w-7xl mx-auto px-4 py-10 lg:py-20">
                <div id="fan-out-section" class="w-full flex flex-col items-center justify-center transition-colors duration-700 mb-20 lg:mb-32 pt-5 lg:pt-10">
                    <div
                        x-data="{
                            loaded: false,
                            cards: [],
                            init() {
                                const mockData = [
                                    { id: 1, title: 'Hürkuş ve Gökbey', desc: 'Hürkuş ve Gökbey karakterleriyle hazırlanan eğlenceli etkinlikler.', img: '{{ asset('project-images/dosyalar/hurkus.jpg') }}' },
                                    { id: 2, title: 'Özel Etkinlikler', desc: 'Farklı yaş gruplarına hitap eden özel etkinlik içerikleri.', img: '{{ asset('project-images/dosyalar/ozel-etkinlik.png') }}' },
                                    { id: 3, title: 'Kiosk Çözümleri', desc: 'Etkinlik alanlarında kullanılan kiosk uygulamalarımız.', img: '{{ asset('project-images/dosyalar/kiosk1.png') }}', link: 'https://kioskteknoloji.com/' },
                                    { id: 4, title: 'Tiyatro Etkinlikleri', desc: 'Çocuklara teknolojiyi sevdiren tiyatro etkinlikleri.', img: '{{ asset('project-images/dosyalar/vid-kapak.jpg') }}' }
                                ];
                                this.cards = mockData;
                                setTimeout(() => { this.loaded = true; }, 500);
                            },
                            checkPosition() {
                                const rect = $el.getBoundingClientRect();
                                if((rect.top + 100) < window.innerHeight) { this.loaded = true; }
                            }
                        }"
                        @scroll.window="checkPosition()"
                        class="w-full flex flex-col items-center justify-center transition-colors duration-700 relative"
                    >
                        <h2 class="text-3xl lg:text-5xl font-extrabold text-white tracking-tight mb-10 lg:mb-20 text-center px-4">
                            Etkinliklerimiz
                        </h2>

                        <div class="relative w-full max-w-5xl h-[300px] items-center justify-center mb-16 hidden lg:flex">
                             <template x-for="(card, index) in cards" :key="card.id">
                                <div class="absolute w-[400px] h-[260px] rounded-[22px] transition-all duration-[1000ms] cursor-pointer hover:scale-105 hover:z-50 bg-white shadow-xl"
                                    :style="loaded ? (['transform: translateX(-275px) translateY(32px) rotate(-6deg); z-index: 1;', 'transform: translateX(-100px) translateY(10px) rotate(-2deg); z-index: 2;', 'transform: translateX(100px) translateY(10px) rotate(2deg); z-index: 3;', 'transform: translateX(275px) translateY(30px) rotate(6deg); z-index: 4;'][index]) : 'transform: scale(0.5); opacity: 0;'">
                                    <img :src="card.img" class="w-full h-full object-cover rounded-[22px]">
                                </div>
                            </template>
                        </div>

                        <div class="w-full max-w-6xl px-4 lg:px-6 mt-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                                <template x-for="(card, index) in cards" :key="card.id">
                                    <div
                                        class="group relative bg-blue-200 rounded-[20px] lg:rounded-[30px] p-4 shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden flex flex-col"
                                        :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                                        :style="`transition-delay: ${index * 150}ms`"
                                    >
                                        <div class="relative h-48 lg:h-64 w-full rounded-[15px] lg:rounded-[20px] overflow-hidden mb-4 lg:mb-6 bg-gray-200">
                                            <img :src="card.img" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                        </div>
                                        <div class="px-2 pb-2 flex-1 flex flex-col cursor-pointer" @click="if (card.link) window.open(card.link, '_blank')">
                                            <h3 x-text="card.title" class="text-xl lg:text-2xl font-bold text-gray-900 mb-2 lg:mb-3 group-hover:text-blue-600 transition-colors"></h3>
                                            <p x-text="card.desc" class="text-sm lg:text-base text-gray-600 leading-relaxed"></p>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
             </div>
             
        </div>
    </div>

    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/90 backdrop-blur-md p-4">
        <div @click.away="closeVideo()" class="relative w-full max-w-5xl rounded-2xl overflow-hidden shadow-2xl bg-black">
            <button @click="closeVideo()" class="absolute top-4 right-4 z-20 w-8 h-8 lg:w-10 lg:h-10 bg-white/20 hover:bg-red-600 rounded-full text-white flex items-center justify-center transition"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            <div class="aspect-video w-full">
                <template x-if="modalOpen"><iframe class="w-full h-full" :src="videoSrc + '?autoplay=1'" frameborder="0" allowfullscreen></iframe></template>
            </div>
        </div>
    </div>
</div>
<style>
    .perspective { perspective: 2000px; }
    .preserve-3d { transform-style: preserve-3d; }
    .cabaret-slides-fig {
        transition: transform 0.8s cubic-bezier(0.25, 0.8, 0.25, 1),
                    opacity 0.6s ease-out,
                    z-index 0.3s ease-in-out;
    }
    @keyframes wheel {
        0% { opacity: 1; transform: translateY(0); }
        100% { opacity: 0; transform: translateY(8px); }
    }
    .animate-wheel {
        animation: wheel 1.5s ease-in-out infinite;
    }
</style>
</div>
