<?php

use function Livewire\Volt\{state};

state(['toys' => [
    ['name' => 'Eğitici Ahşap Bloklar', 'price' => '₺299', 'color' => 'bg-red-100 text-red-800'],
    ['name' => 'Robotik Kodlama Seti', 'price' => '₺899', 'color' => 'bg-blue-100 text-blue-800'],
    ['name' => 'Renkli Oyun Hamuru', 'price' => '₺149', 'color' => 'bg-green-100 text-green-800'],
    ['name' => 'Zeka Küpü', 'price' => '₺89', 'color' => 'bg-yellow-100 text-yellow-800'],
]]);

?>

<div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight sm:text-5xl">
                Oyunla Büyüyen Çocuklar İçin
            </h1>
            <p class="mt-4 text-xl text-gray-500 max-w-2xl mx-auto">
                Eğitici, güvenli ve eğlenceli oyuncaklarla çocuklarınızın gelişimine katkıda bulunun.
            </p>
        </div>

        <!-- Swiper -->
        <div class="swiper mySwiper w-full rounded-2xl overflow-hidden shadow-xl mb-16" wire:ignore>
            <div class="swiper-wrapper">
                <div class="swiper-slide bg-indigo-500 h-96 flex items-center justify-center text-white text-3xl font-bold">Yeni Sezon İndirimleri!</div>
                <div class="swiper-slide bg-pink-500 h-96 flex items-center justify-center text-white text-3xl font-bold">Eğitici Setlerde %20 İndirim</div>
                <div class="swiper-slide bg-teal-500 h-96 flex items-center justify-center text-white text-3xl font-bold">Ücretsiz Kargo Fırsatı</div>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next text-white"></div>
            <div class="swiper-button-prev text-white"></div>
        </div>

        <h2 class="text-2xl font-bold text-gray-900 mb-8">Öne Çıkan Oyuncaklar</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($toys as $toy)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow duration-300">
                <div class="h-48 {{ $toy['color'] }} flex items-center justify-center">
                    <x-heroicon-o-gift class="w-16 h-16 opacity-50" />
                </div>
                <div class="p-6">
                    <h3 class="font-semibold text-lg text-gray-900 mb-2">{{ $toy['name'] }}</h3>
                    <div class="flex justify-between items-center mt-4">
                        <span class="text-xl font-bold text-indigo-600">{{ $toy['price'] }}</span>
                        <button class="bg-indigo-50 text-indigo-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-100 transition-colors">
                            Sepete Ekle
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <script>
        document.addEventListener('livewire:navigate.hoverd', () => {
            initSwiper();
        });
        
        document.addEventListener('DOMContentLoaded', () => {
            initSwiper();
        });

        function initSwiper() {
            new Swiper(".mySwiper", {
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                },
                loop: true,
            });
        }
    </script>
</div>

