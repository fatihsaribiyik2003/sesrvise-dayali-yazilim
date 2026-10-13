<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'ikuToys - Yeni Nesil Oyuncaklar' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 font-sans antialiased">
    <header class="bg-white shadow-sm border-b border-gray-200" x-data="{ hideHeader: false }" @hide-header.window="hideHeader = true" @show-header.window="hideHeader = false" x-show="!hideHeader" x-transition>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <x-heroicon-o-puzzle-piece class="w-8 h-8 text-indigo-600" />
                    <span class="font-bold text-xl text-indigo-900">ikuToys</span>
                </div>
                <nav class="hidden md:flex space-x-8">
                    <a href="#" class="text-gray-500 hover:text-indigo-600 transition-colors">Ana Sayfa</a>
                    <a href="#" class="text-gray-500 hover:text-indigo-600 transition-colors">Oyuncaklar</a>
                    <a href="#" class="text-gray-500 hover:text-indigo-600 transition-colors">Hakkımızda</a>
                    <a href="#" class="text-gray-500 hover:text-indigo-600 transition-colors">İletişim</a>
                </nav>
            </div>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="bg-white border-t border-gray-200 mt-12 py-8">
        <div class="max-w-7xl mx-auto px-4 text-center text-gray-500 text-sm">
            &copy; {{ date('Y') }} ikuToys. Tüm hakları saklıdır.
        </div>
    </footer>

    @livewireScripts
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</body>
</html>
