<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IkuToys - Ana Sayfa </title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-white">


    @livewire('components.header')
    
    @livewire('components.vurgu')

    @livewire('components.test3')



    @livewire('components.newwhychooseus')

    @livewire('components.firmaSlider')

    @livewire('components.kurucular')

    @livewire('components.asamagosterici')


    @livewire('components.footer')



  
    {{-- @livewire('components.chooseus') --}}

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        // === Sticky Navigasyon ===
        const nav = document.getElementById('main-nav');
        const stickyLogo = document.getElementById('sticky-logo');
        const header = document.querySelector('header');
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        if (nav && stickyLogo && header) {
            const heroHeight = header.offsetHeight;

            function handleScroll() {
                if (window.scrollY > heroHeight - 50) {
                    nav.classList.add('sticky-nav');
                    stickyLogo.classList.remove('hidden');
                } else {
                    nav.classList.remove('sticky-nav');
                    stickyLogo.classList.add('hidden');
                }
            }

            window.addEventListener('scroll', handleScroll);
        }

        // === Mobil Menü ===
        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', function () {
                mobileMenu.classList.toggle('hidden');
                const icon = mobileMenuButton.querySelector('ion-icon');
                if (icon) {
                    if (mobileMenu.classList.contains('hidden')) {
                        icon.setAttribute('name', 'menu-outline');
                    } else {
                        icon.setAttribute('name', 'close-outline');
                    }
                }
            });
        }

        // === Slider (Fade Efekti) ===
        const fadeSlides = document.querySelectorAll('.image-fade-slide');

        if (fadeSlides.length > 0) {
            let currentIndex = 0;
            const slideCount = fadeSlides.length;
            const slideInterval = 4000; // 4 saniye

            // Başlangıçta sadece ilk slide görünür olsun
            fadeSlides.forEach((slide, i) => {
                slide.classList.add('transition-opacity', 'duration-1000', 'ease-in-out');
                slide.classList.add(i === 0 ? 'opacity-100' : 'opacity-0');
            });

            setInterval(() => {
                // Mevcut slide'ı gizle
                fadeSlides[currentIndex].classList.remove('opacity-100');
                fadeSlides[currentIndex].classList.add('opacity-0');

                // Sonraki indeksi hesapla
                currentIndex = (currentIndex + 1) % slideCount;

                // Yeni slide'ı göster
                fadeSlides[currentIndex].classList.remove('opacity-0');
                fadeSlides[currentIndex].classList.add('opacity-100');
            }, slideInterval);
        }
    });
    </script>
    @livewireScripts
</body>
</html>
