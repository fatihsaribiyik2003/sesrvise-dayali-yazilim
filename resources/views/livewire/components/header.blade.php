<?php
use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Locked;
use App\Services\Cart;

new class extends Component {
    #[Locked]
    public array $cartItems = [];

    public function mount() { $this->refreshCart(); }

    #[On('cart-updated')]
    public function refreshCart() { $this->cartItems = app(Cart::class)->items(); }

    #[On('add-to-cart')]
    public function addToCart($item) {
        app(Cart::class)->add((int) ($item['id'] ?? 0), (int) ($item['quantity'] ?? 1), $item['options'][0] ?? 'Standart');
        $this->refreshCart();
    }

    public function removeItem(int $index) {
        $this->resetValidation();
        app(Cart::class)->remove($index);
        $this->refreshCart();
        $this->dispatch('cart-updated');
    }

    public function updateQuantity(int $index, int $change) {
        $this->resetValidation();
        app(Cart::class)->change($index, $change);
        $this->refreshCart();
        $this->dispatch('cart-updated');
    }

    public function getCartTotalProperty() { return app(Cart::class)->total(); }
}; ?>


<div x-data="{ isSticky: false, mobileMenuOpen: false, cartOpen: false }"
     @scroll.window="isSticky = window.scrollY > 50"
     @keydown.escape.window="cartOpen = false"
     @open-cart.window="cartOpen = true">
    
    <!-- Top Fixed Navbar -->
    <nav class="fixed top-0 left-0 right-0 w-full transition-all duration-300 py-3 px-4 z-50 bg-white"
         :class="isSticky ? 'border-b border-gray-200 shadow-md' : 'shadow-sm'">
        <div class="max-w-[1400px] mx-auto flex items-center justify-between">

            <!-- Logo -->
            <div class="select-none block shrink-0 mr-8">
                <a href="{{ route('home') }}".hover class="block">
                    <h1 class="text-2xl md:text-3xl font-extrabold text-[#911c27] tracking-tight">IkuToys</h1>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex flex-1 items-center justify-between z-50">
                
                <!-- Main Nav Links -->
                <ul class="flex items-center space-x-1 lg:space-x-4 font-semibold text-sm transition-colors duration-300 text-gray-700 list-none m-0 p-0">
                    <li class="list-none m-0 p-0"><a href="{{ route('home') }}".hover class="py-2 px-2 lg:px-3 rounded-md transition-colors after:hidden before:hidden block relative {{ request()->routeIs('home') ? 'text-[#911c27] font-black' : 'hover:text-[#911c27]' }}">Anasayfa</a></li>
                    <li class="list-none m-0 p-0"><a href="{{ route('about-us') }}".hover class="py-2 px-2 lg:px-3 rounded-md transition-colors after:hidden before:hidden block relative {{ request()->routeIs('about-us') ? 'text-[#911c27] font-black' : 'hover:text-[#911c27]' }}">Hakkımızda</a></li>
                    <li class="list-none m-0 p-0"><a href="{{ route('tanitimlarimiz') }}".hover class="py-2 px-2 lg:px-3 rounded-md transition-colors after:hidden before:hidden block relative {{ request()->routeIs('tanitimlarimiz') ? 'text-[#911c27] font-black' : 'hover:text-[#911c27]' }}">Tanıtımlarımız</a></li>
                    <li class="list-none m-0 p-0"><a href="{{ route('products') }}".hover class="py-2 px-2 lg:px-3 rounded-md transition-colors after:hidden before:hidden block relative {{ request()->routeIs('products') ? 'text-[#911c27] font-black' : 'hover:text-[#911c27]' }}">Ürünlerimiz</a></li>
                    <li class="list-none m-0 p-0"><a href="{{ route('faqs') }}".hover class="py-2 px-2 lg:px-3 rounded-md transition-colors after:hidden before:hidden block relative {{ request()->routeIs('faqs') ? 'text-[#911c27] font-black' : 'hover:text-[#911c27]' }}">S.S.S.</a></li>

                    <li class="list-none m-0 p-0"><a href="{{ route('dashboard') }}".hover class="py-2 px-2 lg:px-3 rounded-md transition-colors after:hidden before:hidden block relative {{ request()->routeIs('dashboard') ? 'text-[#911c27] font-black' : 'hover:text-[#911c27]' }}">Hesabım</a></li>
                </ul>

                <!-- Utility Links -->
                <ul class="flex items-center space-x-2 font-semibold text-sm list-none m-0 p-0">
                    <li class="flex flex-col justify-center pl-3 lg:pl-4 border-l border-gray-200 text-[10px] lg:text-xs text-gray-600 leading-[1.2] list-none m-0">
                        <a href="tel:+908501234567" class="flex items-center hover:text-[#911c27] transition-colors after:hidden before:hidden">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" class="h-3 w-3 lg:h-3.5 lg:w-3.5 fill-current">
                                <path d="M224.2 89C216.3 70.1 195.7 60.1 176.1 65.4L170.6 66.9C106 84.5 50.8 147.1 66.9 223.3C104 398.3 241.7 536 416.7 573.1C493 589.3 555.5 534 573.1 469.4L574.6 463.9C580 444.2 569.9 423.6 551.1 415.8L453.8 375.3C437.3 368.4 418.2 373.2 406.8 387.1L368.2 434.3C297.9 399.4 241.3 341 208.8 269.3L253 233.3C266.9 222 271.6 202.9 264.8 186.3L224.2 89z"/>
                            </svg>
                            <span class="ml-1.5 font-medium">+90 850 123 45 67</span>
                        </a>
                        <a href="mailto:info@ikutoys.com" class="flex items-center hover:text-[#911c27] transition-colors mt-1 after:hidden before:hidden">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" class="h-3 w-3 lg:h-3.5 lg:w-3.5 fill-current">
                                <path d="M112 128C85.5 128 64 149.5 64 176C64 191.1 71.1 205.3 83.2 214.4L291.2 370.4C308.3 383.2 331.7 383.2 348.8 370.4L556.8 214.4C568.9 205.3 576 191.1 576 176C576 149.5 554.5 128 528 128L112 128zM64 260L64 448C64 483.3 92.7 512 128 512L512 512C547.3 512 576 483.3 576 448L576 260L377.6 408.8C343.5 434.4 296.5 434.4 262.4 408.8L64 260z"/>
                            </svg>
                            <span class="ml-1.5 font-medium">info@ikutoys.com</span>
                        </a>
                    </li>
                    
                    <li class="flex items-center gap-1 border-l border-gray-200 pl-3 lg:pl-4 ml-1 lg:ml-2 list-none m-0">
                        <a href="#" class="py-2 px-1 rounded-md text-gray-900 font-bold hover:text-[#911c27] transition-colors after:hidden before:hidden">TR</a>
                        <span class="text-gray-300">|</span>
                        <a href="#" class="py-2 px-1 rounded-md text-gray-500 hover:text-[#911c27] transition-colors after:hidden before:hidden">EN</a>
                    </li>
                    <li class="ml-1 lg:ml-2 list-none m-0 relative group">
                        <a href="{{ route('application') }}".hover class="bg-[#911c27] hover:bg-black text-white py-2.5 px-6 rounded-full transition-all shadow-[0_4px_14px_0_rgba(145,28,39,0.39)] hover:shadow-lg font-bold after:hidden before:hidden relative z-10 block">Randevu Al</a>
                        
                        <!-- Premium Tooltip -->
                        <div class="absolute top-full left-1/2 -translate-x-1/2 mt-3 w-max bg-gray-900 text-white text-[10px] lg:text-xs font-bold tracking-widest uppercase py-2 px-4 rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 shadow-xl z-20 flex flex-col items-center">
                            Terzilik / Tamir Onarım Bakım
                            <!-- Tooltip Arrow -->
                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 border-4 border-transparent border-b-gray-900"></div>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Right Side: Social & Mobile Toggle -->
            <div class="flex items-center gap-4 shrink-0">
                <!-- Cart Icon -->
                <button @click="cartOpen = true" class="relative p-2 text-gray-700 hover:text-[#911c27] transition-colors focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                    </svg>
                    @if(count($cartItems) > 0)
                        <span class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-[#911c27] rounded-full">{{ count($cartItems) }}</span>
                    @endif
                </button>

                <!-- Social Icons (Desktop only) -->
                <div class="hidden md:flex items-center space-x-3 transition-colors duration-300 text-gray-500">
                    <a href="{{ config('company.social.instagram') }}" target="_blank" title="Instagram" class="hover:text-[#911c27] transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" class="h-6 w-6 fill-current">
                            <path d="M320.3 205C256.8 204.8 205.2 256.2 205 319.7C204.8 383.2 256.2 434.8 319.7 435C383.2 435.2 434.8 383.8 435 320.3C435.2 256.8 383.8 205.2 320.3 205zM319.7 245.4C360.9 245.2 394.4 278.5 394.6 319.7C394.8 360.9 361.5 394.4 320.3 394.6C279.1 394.8 245.6 361.5 245.4 320.3C245.2 279.1 278.5 245.6 319.7 245.4zM413.1 200.3C413.1 185.5 425.1 173.5 439.9 173.5C454.7 173.5 466.7 185.5 466.7 200.3C466.7 215.1 454.7 227.1 439.9 227.1C425.1 227.1 413.1 215.1 413.1 200.3zM542.8 227.5C541.1 191.6 532.9 159.8 506.6 133.6C480.4 107.4 448.6 99.2 412.7 97.4C375.7 95.3 264.8 95.3 227.8 97.4C192 99.1 160.2 107.3 133.9 133.5C107.6 159.7 99.5 191.5 97.7 227.4C95.6 264.4 95.6 375.3 97.7 412.3C99.4 448.2 107.6 480 133.9 506.2C160.2 532.4 191.9 540.6 227.8 542.4C264.8 544.5 375.7 544.5 412.7 542.4C448.6 540.7 480.4 532.5 506.6 506.2C532.8 480 541 448.2 542.8 412.3C544.9 375.3 544.9 264.5 542.8 227.5zM495 452C487.2 471.6 472.1 486.7 452.4 494.6C422.9 506.3 352.9 503.6 320.3 503.6C287.7 503.6 217.6 506.2 188.2 494.6C168.6 486.8 153.5 471.7 145.6 452C133.9 422.5 136.6 352.5 136.6 319.9C136.6 287.3 134 217.2 145.6 187.8C153.4 168.2 168.5 153.1 188.2 145.2C217.7 133.5 287.7 136.2 320.3 136.2C352.9 136.2 423 133.6 452.4 145.2C472 153 487.1 168.1 495 187.8C506.7 217.3 504 287.3 504 319.9C504 352.5 506.7 422.6 495 452z"/>
                        </svg>
                    </a>
                    <a href="{{ config('company.social.youtube') }}" target="_blank" title="YouTube" class="hover:text-[#911c27] transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" class="h-6 w-6 fill-current">
                            <path d="M581.7 188.1C575.5 164.4 556.9 145.8 533.4 139.5C490.9 128 320.1 128 320.1 128C320.1 128 149.3 128 106.7 139.5C83.2 145.8 64.7 164.4 58.4 188.1C47 231 47 320.4 47 320.4C47 320.4 47 409.8 58.4 452.7C64.7 476.3 83.2 494.2 106.7 500.5C149.3 512 320.1 512 320.1 512C320.1 512 490.9 512 533.5 500.5C557 494.2 575.5 476.3 581.8 452.7C593.2 409.8 593.2 320.4 593.2 320.4C593.2 320.4 593.2 231 581.8 188.1zM264.2 401.6L264.2 239.2L406.9 320.4L264.2 401.6z"/>
                        </svg>
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 transition-colors focus:outline-none text-gray-700 hover:text-[#911c27]">
                    <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                        <path d="M96 160C96 142.3 110.3 128 128 128L512 128C529.7 128 544 142.3 544 160C544 177.7 529.7 192 512 192L128 192C110.3 192 96 177.7 96 160zM96 320C96 302.3 110.3 288 128 288L512 288C529.7 288 544 302.3 544 320C544 337.7 529.7 352 512 352L128 352C110.3 352 96 337.7 96 320zM544 480C544 497.7 529.7 512 512 512L128 512C110.3 512 96 497.7 96 480C96 462.3 110.3 448 128 448L512 448C529.7 448 544 462.3 544 480z"/>
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>

        <!-- Mobile Menu Dropdown -->
        <div x-show="mobileMenuOpen" x-cloak 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             class="md:hidden absolute top-full left-0 w-full bg-white shadow-xl border-t border-gray-100">
            <ul class="flex flex-col text-gray-800 font-medium py-2 list-none m-0 p-0">
                <li class="list-none m-0 p-0"><a href="{{ route('home') }}".hover x-on:click="mobileMenuOpen = false" class="block w-full px-6 py-4 border-b border-gray-50 transition-colors after:hidden before:hidden {{ request()->routeIs('home') ? 'bg-red-50 text-[#911c27] font-black' : 'hover:bg-gray-50 hover:text-[#911c27]' }}">Anasayfa</a></li>
                <li class="list-none m-0 p-0"><a href="{{ route('about-us') }}".hover x-on:click="mobileMenuOpen = false" class="block w-full px-6 py-4 border-b border-gray-50 transition-colors after:hidden before:hidden {{ request()->routeIs('about-us') ? 'bg-red-50 text-[#911c27] font-black' : 'hover:bg-gray-50 hover:text-[#911c27]' }}">Hakkımızda</a></li>
                <li class="list-none m-0 p-0"><a href="{{ route('tanitimlarimiz') }}".hover x-on:click="mobileMenuOpen = false" class="block w-full px-6 py-4 border-b border-gray-50 transition-colors after:hidden before:hidden {{ request()->routeIs('tanitimlarimiz') ? 'bg-red-50 text-[#911c27] font-black' : 'hover:bg-gray-50 hover:text-[#911c27]' }}">Tanıtımlarımız</a></li>
                <li class="list-none m-0 p-0"><a href="{{ route('products') }}".hover x-on:click="mobileMenuOpen = false" class="block w-full px-6 py-4 border-b border-gray-50 transition-colors after:hidden before:hidden {{ request()->routeIs('products') ? 'bg-red-50 text-[#911c27] font-black' : 'hover:bg-gray-50 hover:text-[#911c27]' }}">Ürünlerimiz</a></li>
                <li class="list-none m-0 p-0"><a href="{{ route('faqs') }}".hover x-on:click="mobileMenuOpen = false" class="block w-full px-6 py-4 border-b border-gray-50 transition-colors after:hidden before:hidden {{ request()->routeIs('faqs') ? 'bg-red-50 text-[#911c27] font-black' : 'hover:bg-gray-50 hover:text-[#911c27]' }}">S.S.S.</a></li>

                <li class="list-none m-0 p-0"><a href="{{ route('dashboard') }}".hover x-on:click="mobileMenuOpen = false" class="block w-full px-6 py-4 border-b border-gray-50 transition-colors after:hidden before:hidden {{ request()->routeIs('dashboard') ? 'bg-red-50 text-[#911c27] font-black' : 'hover:bg-gray-50 hover:text-[#911c27]' }}">Hesabım</a></li>
                
                <li class="flex flex-col px-6 py-4 border-b border-gray-50 text-sm text-gray-600 gap-2">
                    <a href="tel:+908501234567" class="flex items-center hover:text-[#911c27] transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" class="h-4 w-4 fill-current">
                            <path d="M224.2 89C216.3 70.1 195.7 60.1 176.1 65.4L170.6 66.9C106 84.5 50.8 147.1 66.9 223.3C104 398.3 241.7 536 416.7 573.1C493 589.3 555.5 534 573.1 469.4L574.6 463.9C580 444.2 569.9 423.6 551.1 415.8L453.8 375.3C437.3 368.4 418.2 373.2 406.8 387.1L368.2 434.3C297.9 399.4 241.3 341 208.8 269.3L253 233.3C266.9 222 271.6 202.9 264.8 186.3L224.2 89z"/>
                        </svg>
                        <span class="ml-2 font-medium">+90 850 123 45 67</span>
                    </a>
                    <a href="mailto:info@ikutoys.com" class="flex items-center hover:text-[#911c27] transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" class="h-4 w-4 fill-current">
                            <path d="M112 128C85.5 128 64 149.5 64 176C64 191.1 71.1 205.3 83.2 214.4L291.2 370.4C308.3 383.2 331.7 383.2 348.8 370.4L556.8 214.4C568.9 205.3 576 191.1 576 176C576 149.5 554.5 128 528 128L112 128zM64 260L64 448C64 483.3 92.7 512 128 512L512 512C547.3 512 576 483.3 576 448L576 260L377.6 408.8C343.5 434.4 296.5 434.4 262.4 408.8L64 260z"/>
                        </svg>
                        <span class="ml-2 font-medium">info@ikutoys.com</span>
                    </a>
                </li>
                
                <li class="px-6 py-4 border-b border-gray-50 flex items-center justify-center gap-4">
                    <a href="#" class="text-gray-900 font-bold hover:text-[#911c27] transition-colors">TR</a>
                    <span class="text-gray-300">|</span>
                    <a href="#" class="text-gray-500 hover:text-[#911c27] transition-colors">EN</a>
                </li>
                <li class="px-6 py-4 border-b border-gray-50">
                    <a href="{{ route('application') }}".hover class="inline-block bg-[#111111] hover:bg-[#911c27] text-white py-2 px-6 rounded-md transition-colors shadow-sm w-full text-center">Randevu Al</a>
                </li>
                
                <!-- Social Mobile -->
                <li class="px-6 py-4 flex justify-center items-center gap-6 text-gray-400">
                    <a href="{{ config('company.social.instagram') }}" target="_blank" class="hover:text-[#911c27]"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" class="h-8 w-8 fill-current"><path d="M320.3 205C256.8 204.8 205.2 256.2 205 319.7C204.8 383.2 256.2 434.8 319.7 435C383.2 435.2 434.8 383.8 435 320.3C435.2 256.8 383.8 205.2 320.3 205zM319.7 245.4C360.9 245.2 394.4 278.5 394.6 319.7C394.8 360.9 361.5 394.4 320.3 394.6C279.1 394.8 245.6 361.5 245.4 320.3C245.2 279.1 278.5 245.6 319.7 245.4zM413.1 200.3C413.1 185.5 425.1 173.5 439.9 173.5C454.7 173.5 466.7 185.5 466.7 200.3C466.7 215.1 454.7 227.1 439.9 227.1C425.1 227.1 413.1 215.1 413.1 200.3zM542.8 227.5C541.1 191.6 532.9 159.8 506.6 133.6C480.4 107.4 448.6 99.2 412.7 97.4C375.7 95.3 264.8 95.3 227.8 97.4C192 99.1 160.2 107.3 133.9 133.5C107.6 159.7 99.5 191.5 97.7 227.4C95.6 264.4 95.6 375.3 97.7 412.3C99.4 448.2 107.6 480 133.9 506.2C160.2 532.4 191.9 540.6 227.8 542.4C264.8 544.5 375.7 544.5 412.7 542.4C448.6 540.7 480.4 532.5 506.6 506.2C532.8 480 541 448.2 542.8 412.3C544.9 375.3 544.9 264.5 542.8 227.5zM495 452C487.2 471.6 472.1 486.7 452.4 494.6C422.9 506.3 352.9 503.6 320.3 503.6C287.7 503.6 217.6 506.2 188.2 494.6C168.6 486.8 153.5 471.7 145.6 452C133.9 422.5 136.6 352.5 136.6 319.9C136.6 287.3 134 217.2 145.6 187.8C153.4 168.2 168.5 153.1 188.2 145.2C217.7 133.5 287.7 136.2 320.3 136.2C352.9 136.2 423 133.6 452.4 145.2C472 153 487.1 168.1 495 187.8C506.7 217.3 504 287.3 504 319.9C504 352.5 506.7 422.6 495 452z"/></svg></a>
                    <a href="{{ config('company.social.youtube') }}" target="_blank" class="hover:text-[#911c27]"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" class="h-8 w-8 fill-current"><path d="M581.7 188.1C575.5 164.4 556.9 145.8 533.4 139.5C490.9 128 320.1 128 320.1 128C320.1 128 149.3 128 106.7 139.5C83.2 145.8 64.7 164.4 58.4 188.1C47 231 47 320.4 47 320.4C47 320.4 47 409.8 58.4 452.7C64.7 476.3 83.2 494.2 106.7 500.5C149.3 512 320.1 512 320.1 512C320.1 512 490.9 512 533.5 500.5C557 494.2 575.5 476.3 581.8 452.7C593.2 409.8 593.2 320.4 593.2 320.4C593.2 320.4 593.2 231 581.8 188.1zM264.2 401.6L264.2 239.2L406.9 320.4L264.2 401.6z"/></svg></a>
                </li>
            </ul>
        </div>
    </nav>


    <!-- Shopping Cart Offcanvas -->
    <div x-show="cartOpen" x-cloak class="relative z-[100]" aria-labelledby="slide-over-title" role="dialog" aria-modal="true">
        <!-- Background backdrop -->
        <div x-show="cartOpen" 
             x-transition:enter="ease-in-out duration-500" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in-out duration-500" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0" 
             class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" 
             @click="cartOpen = false"></div>

        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute inset-0 overflow-hidden">
                <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full sm:pl-10">
                    
                    <div x-show="cartOpen" 
                         x-transition:enter="transform transition ease-in-out duration-500" 
                         x-transition:enter-start="translate-x-full" 
                         x-transition:enter-end="translate-x-0" 
                         x-transition:leave="transform transition ease-in-out duration-500" 
                         x-transition:leave-start="translate-x-0" 
                         x-transition:leave-end="translate-x-full" 
                         class="pointer-events-auto w-screen max-w-md">
                        
                        <div class="flex h-full flex-col overflow-y-scroll bg-white shadow-2xl">
                            <!-- Header -->
                            <div class="flex-1 overflow-y-auto px-4 py-6 sm:px-6">
                                <div class="flex items-start justify-between">
                                    <h2 class="text-xl font-extrabold text-gray-900" id="slide-over-title">Alışveriş Sepeti</h2>
                                    <div class="ml-3 flex h-7 items-center">
                                        <button type="button" @click="cartOpen = false" class="relative -m-2 p-2 text-gray-400 hover:text-[#911c27] transition-colors focus:outline-none">
                                            <span class="absolute -inset-0.5"></span>
                                            <span class="sr-only">Kapat</span>
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                @error('cart') <p role="alert" class="text-red-600 text-sm mt-4">{{ $message }}</p> @enderror
                                <!-- Cart Items -->
                                <div class="mt-8">
                                    <div class="flow-root">
                                        <ul role="list" class="-my-6 divide-y divide-gray-100">
                                            @forelse($cartItems as $index => $item)
                                                <li wire:key="cart-{{ $index }}-{{ $item['id'] }}" class="flex py-6 group">
                                                    <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-[1rem] border border-gray-100 bg-gray-50">
                                                        <img src="{{ $item['image'] ?? '/images/instagramResimleri/iku-marka-yuzu-2.jpg' }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover object-[center_20%] group-hover:scale-110 transition-transform duration-500">
                                                    </div>
                                                    <div class="ml-4 flex flex-1 flex-col justify-center">
                                                        <div>
                                                            <div class="flex justify-between text-base font-bold text-gray-900">
                                                                <h3><a href="{{ isset($item['slug']) ? route('product-detail', $item['slug']) : route('products') }}" class="hover:text-[#911c27] transition-colors">{{ $item['name'] }}</a></h3>
                                                                <p class="ml-4 tracking-tight">₺{{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }}</p>
                                                            </div>
                                                            <p class="mt-1 text-sm text-gray-500 font-medium">
                                                                @if(!empty($item['options']))
                                                                    {{ implode(', ', $item['options']) }}
                                                                @else
                                                                    100% El Yapımı
                                                                @endif
                                                            </p>
                                                        </div>
                                                        <div class="flex flex-1 items-end justify-between text-sm mt-3">
                                                            <div class="flex items-center border border-gray-200 rounded-lg bg-gray-50">
                                                                <button wire:click="updateQuantity({{ $index }}, -1)" class="px-3 py-1 text-gray-500 hover:text-[#911c27] hover:bg-red-50 transition-colors rounded-l-lg font-bold">-</button>
                                                                <span class="px-2 py-1 font-bold text-gray-900">{{ $item['quantity'] }}</span>
                                                                <button wire:click="updateQuantity({{ $index }}, 1)" class="px-3 py-1 text-gray-500 hover:text-[#911c27] hover:bg-red-50 transition-colors rounded-r-lg font-bold">+</button>
                                                            </div>
                                                            <div class="flex">
                                                                <button type="button" wire:click="removeItem({{ $index }})" class="font-bold text-gray-400 hover:text-[#911c27] transition-colors flex items-center gap-1">
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                                    Sil
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                             @empty
                                                <li class="py-10 text-center">
                                                    <img
                                                        src="/images/assets/sepet-bos-ayi.png"
                                                        alt="Sepet boş - IkuToys Maskot Ayısı"
                                                        class="w-40 h-40 mx-auto object-contain mb-4 drop-shadow-lg"
                                                        style="animation: float-bear 3s ease-in-out infinite;"
                                                    >
                                                    <style>
                                                        @keyframes float-bear {
                                                            0%, 100% { transform: translateY(0); }
                                                            50% { transform: translateY(-8px); }
                                                        }
                                                    </style>
                                                    <p class="text-gray-700 font-bold text-lg">Sepetiniz şu an boş.</p>
                                                    <p class="text-gray-400 text-sm mt-1">Arkadaşımız da sizi bekliyor 🐻</p>
                                                </li>
                                            @endforelse
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer / Checkout -->
                            <div class="border-t border-gray-200 px-4 py-6 sm:px-6 bg-[#f8f9fa]">
                                <div class="flex justify-between text-lg font-black text-gray-900 mb-2">
                                    <p>Ara Toplam</p>
                                    <p class="tracking-tight">₺{{ number_format($this->cartTotal, 2, ',', '.') }}</p>
                                </div>
                                <p class="mt-0.5 text-sm text-gray-500 mb-6 font-medium">Sipariş toplamını bir sonraki adımda kontrol edebilirsiniz.</p>
                                <div class="mt-6 flex flex-col gap-3">
                                    <a href="{{ route('payment') }}".hover @click="cartOpen = false" class="flex items-center justify-center rounded-2xl border border-transparent bg-[#911c27] px-6 py-4 text-base font-bold text-white shadow-lg shadow-red-900/20 hover:shadow-xl hover:shadow-red-900/30 hover:-translate-y-1 transition-all duration-300">
                                        Siparişi Tamamla
                                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                    </a>
                                    <a href="{{ route('payment') }}" class="flex items-center justify-center rounded-2xl border-2 border-gray-200 bg-white px-6 py-4 text-base font-bold text-gray-900 hover:border-gray-300 hover:bg-gray-50 transition-all duration-300">
                                        Sepeti Görüntüle
                                    </a>
                                </div>
                                <div class="mt-6 flex justify-center text-center text-sm text-gray-500 font-medium">
                                    <p>
                                        veya
                                        <button type="button" @click="cartOpen = false" class="font-bold text-[#911c27] hover:text-red-800 transition-colors ml-1">
                                            Alışverişe Devam Et
                                            <span aria-hidden="true"> &rarr;</span>
                                        </button>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

