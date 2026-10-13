<!DOCTYPE html>
<html lang="tr">
    <head>
        @include('partials.head')


    </head>
    <body class="min-h-screen bg-white text-black relative font-sans antialiased">
        @persist('header')
            @livewire('components.header')
        @endpersist

        {{ $slot }}
        @fluxScripts
        @persist('footer')
            @livewire('components.footer')
        @endpersist
        <x-notification/>
        <x-input-error/>
        <x-whatsapp-button />
        @yield('scripts')
    </body>
</html>
