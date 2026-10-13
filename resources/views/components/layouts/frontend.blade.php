<!DOCTYPE html>
<html lang="tr">
    <head>
        @include('partials.head')

    </head>
    <body class="min-h-screen text-black relative site-bg-grid font-sans antialiased">

        {{-- ✅ Progress Bar (sayfa geçişinde kırmızı çubuk) --}}
        <div
            class="fixed top-0 left-0 right-0 h-[3px] bg-[#911c27] z-[9999] origin-left"
            style="transform: scaleX(0); transition: transform 0.3s ease;"
            x-data
            x-on:livewire:navigate-initiated.window="$el.style.transform = 'scaleX(0.7)'"
            x-on:livewire:navigated.window="$el.style.transform = 'scaleX(1)'; setTimeout(() => { $el.style.transition = 'opacity 0.3s'; $el.style.opacity = '0'; setTimeout(() => { $el.style.transform = 'scaleX(0)'; $el.style.opacity = '1'; $el.style.transition = 'transform 0.3s ease'; }, 300); }, 200)"
        ></div>

        {{-- ✅ wire:offline - İnternet bağlantısı kesilince uyarı --}}
        <div
            wire:offline
            class="fixed bottom-4 left-1/2 -translate-x-1/2 z-[9998] bg-gray-900 text-white text-sm font-semibold px-5 py-3 rounded-xl shadow-2xl flex items-center gap-3"
        >
            <svg class="w-5 h-5 text-red-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636a9 9 0 010 12.728M15.536 8.464a5 5 0 010 7.072M12 12h.01M8.464 15.536a5 5 0 010-7.072M5.636 18.364a9 9 0 010-12.728"/>
            </svg>
            İnternet bağlantınız kesildi. Lütfen bağlantınızı kontrol edin.
        </div>
        @persist('header')
            @livewire('components.header')
        @endpersist

        {{ $slot }}

        @fluxScripts
        @persist('footer')
            @livewire('components.footer')
        @endpersist
        
        <x-whatsapp-button />
        
        @yield('scripts')
    </body>
</html>
