<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new
#[Layout('components.layouts.frontend')]
class extends Component {
    #[\Livewire\Attributes\Locked]
    public string $slug = '';
    public array $product = [];

    public int $stock = 0;

    public function mount(string $slug): void
    {
        $this->slug = $slug;
        $productModel = \App\Models\Product::with('images', 'category')->active()->where('slug', $slug)->firstOrFail();



        $img = $productModel->images->firstWhere('is_main', true)?->image_path ?? $productModel->images->first()?->image_path ?? '';
        $allImages = $productModel->images->pluck('image_path')->toArray();
        if (empty($allImages)) $allImages = [''];

        // Eski formata çeviriyoruz ki alttaki kodlar çok değişmesin
        $this->product = [
            'id' => $productModel->id,
            'badge' => $productModel->badge ?? null,
            'name' => $productModel->name,
            'price' => $productModel->price,
            'old_price' => $productModel->discount_price,
            'description' => $productModel->description,
            'images' => $allImages,
            'category' => $productModel->category->name ?? 'Genel',
            'subtitle' => $productModel->subtitle ?? '',
            'tags' => [],
            // Aşağıdakiler statik kalabilir veya modelden alınabilir
            'rating' => 5.0,
            'reviews' => 24,
            'sizes' => [
                ['label' => 'M', 'cm' => '30cm'],
                ['label' => 'L', 'cm' => '50cm'],
                ['label' => 'XL', 'cm' => '70cm']
            ],
            'features' => [
                "Stok: {$productModel->stock} Adet",
                "Materyal: Premium Pelüş",
                "Yaş: 3+ Yaş için uygun"
            ],
            'care' => '30 derecede hassas yıkama önerilir.',
            'details' => $productModel->description,
        ];

        $this->stock = (int) $productModel->stock;
    }

    public function addToCart(int $quantity, string $size): bool
    {
        $this->resetValidation();
        $product = \App\Models\Product::active()->where('slug', $this->slug)->firstOrFail();
        try {
            app(\App\Services\Cart::class)->add($product->id, $quantity, $size);
            $this->dispatch('cart-updated');
            return true;
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->addError('cart', $e->validator->errors()->first());
            return false;
        }
    }

}; ?>

<div class="bg-white min-h-screen font-sans pt-20 text-gray-900 selection:bg-[#911c27] selection:text-white"
     x-data="{
         activeTab: 'ozellikler',
         quantity: 1,
         selectedSize: '{{ $product['sizes'][0]['label'] ?? 'M' }}',
         activeImage: 0,
         addedToCart: false,
         async handleAddToCart() {
             if (this.quantity > $wire.stock) return;
             if (!await $wire.addToCart(this.quantity, this.selectedSize)) return;
             this.addedToCart = true;
             this.quantity = 1;
             window.dispatchEvent(new CustomEvent('open-cart'));
             setTimeout(() => this.addedToCart = false, 2000);
         }
     }"
     @stock-updated.window="if (quantity > $wire.stock) quantity = Math.max(1, $wire.stock)">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <nav class="py-5 flex items-center gap-2 text-sm text-gray-400 font-medium">
            <a href="{{ route('home') }}".hover class="hover:text-[#911c27] transition-colors">Anasayfa</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('products') }}".hover class="hover:text-[#911c27] transition-colors">Ürünlerimiz</a>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-900 font-semibold">{{ $product['name'] }}</span>
        </nav>

        {{-- Ana Bölüm --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 pb-20">

            {{-- SOL: Görsel Galerisi --}}
            <div class="space-y-4">
                {{-- Büyük Ana Görsel --}}
                <div class="relative rounded-3xl overflow-hidden bg-gray-50 border border-gray-100 aspect-square cursor-zoom-in group">
                    @foreach($product['images'] as $idx => $img)
                        <img src="{{ $img }}"
                             onerror="this.style.display='none'"
                             alt="{{ $product['name'] }} - {{ $idx + 1 }}"
                             class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-all duration-700"
                             x-show="activeImage === {{ $idx }}"
                             x-transition:enter="transition duration-300"
                             x-transition:enter-start="opacity-0"
                             x-transition:enter-end="opacity-100">
                    @endforeach

                    {{-- Badge --}}
                    @if($product['badge'] ?? null)
                        <span class="absolute top-5 left-5 z-10 bg-[#911c27] text-white text-xs font-black px-3 py-1.5 rounded-full uppercase tracking-wide shadow">{{ $product['badge'] }}</span>
                    @endif

                    {{-- Önceki / Sonraki okları --}}
                    @if(count($product['images']) > 1)
                        <button @click="activeImage = (activeImage - 1 + {{ count($product['images']) }}) % {{ count($product['images']) }}"
                                class="absolute left-3 top-1/2 -translate-y-1/2 z-10 bg-white/80 backdrop-blur-sm hover:bg-white rounded-full w-10 h-10 flex items-center justify-center shadow-lg transition-all hover:scale-110">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button @click="activeImage = (activeImage + 1) % {{ count($product['images']) }}"
                                class="absolute right-3 top-1/2 -translate-y-1/2 z-10 bg-white/80 backdrop-blur-sm hover:bg-white rounded-full w-10 h-10 flex items-center justify-center shadow-lg transition-all hover:scale-110">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    @endif
                </div>

                {{-- Küçük Thumbnail Galerisi --}}
                @if(count($product['images']) > 1)
                    <div class="flex gap-3">
                        @foreach($product['images'] as $idx => $img)
                            <button @click="activeImage = {{ $idx }}"
                                    class="flex-1 rounded-2xl overflow-hidden border-2 transition-all duration-200 aspect-square"
                                    :class="activeImage === {{ $idx }} ? 'border-[#911c27] shadow-lg shadow-[#911c27]/20' : 'border-gray-100 hover:border-gray-300'">
                                <img src="{{ $img }}"
                                     onerror="this.style.display='none'"
                                     alt="{{ $product['name'] }} thumbnail {{ $idx + 1 }}"
                                     class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- SAĞ: Ürün Bilgileri (Sticky) --}}
            <div class="lg:sticky lg:top-24 h-fit">

                {{-- Kategori + Rozetler --}}
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <span class="text-xs font-black text-[#911c27] uppercase tracking-[0.25em]">{{ $product['category'] }}</span>
                    @foreach($product['tags'] as $tag)
                        <span class="text-xs font-semibold bg-gray-100 text-gray-600 rounded-full px-2.5 py-1">{{ $tag }}</span>
                    @endforeach
                </div>

                {{-- Başlık --}}
                <h1 class="text-3xl lg:text-4xl font-black leading-tight mb-2">{{ $product['name'] }}</h1>
                <p class="text-base text-gray-500 font-medium mb-5">{{ $product['subtitle'] }}</p>

                {{-- Yıldız + Yorum --}}
                <div class="flex items-center gap-3 mb-6">
                    <div class="flex items-center gap-0.5">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-4 h-4 text-amber-400 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <span class="text-sm font-semibold text-gray-500">{{ $product['reviews'] }} değerlendirme</span>
                </div>

                {{-- Fiyat --}}
                <div class="flex items-baseline gap-3 mb-8 pb-8 border-b border-gray-100">
                    @if($product['old_price'])
                        <span class="text-xl text-gray-400 line-through font-semibold">₺{{ number_format($product['old_price'], 0, ',', '.') }}</span>
                    @endif
                    <span class="text-4xl font-black text-gray-900">₺{{ number_format($product['price'], 0, ',', '.') }}</span>
                    @if($product['old_price'])
                        <span class="text-sm font-bold text-green-600 bg-green-50 rounded-lg px-2.5 py-1">
                            {{ $product['badge'] }}
                        </span>
                    @endif
                </div>

                {{-- Açıklama --}}
                <p class="text-gray-600 leading-relaxed mb-6 text-[15px]">{{ $product['description'] }}</p>

                @error('cart') <p role="alert" class="text-red-600 mb-4">{{ $message }}</p> @enderror
                {{-- Stok Bilgisi --}}
                <div class="mb-8">
                    <template x-if="$wire.stock > 0">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-green-50 text-green-700 text-sm font-bold">
                            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                            Stokta <span x-text="$wire.stock"></span> adet kaldı
                        </span>
                    </template>
                    <template x-if="$wire.stock <= 0">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-50 text-red-700 text-sm font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Stokta Yok
                        </span>
                    </template>
                </div>

                {{-- Boyut Seçimi --}}
                @if(count($product['sizes']) > 0)
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-sm font-black uppercase tracking-widest text-gray-900">Boyut Seçimi</h3>
                        </div>
                        <div class="flex gap-3">
                            @foreach($product['sizes'] as $size)
                                <button @click="selectedSize = '{{ $size['label'] }}'"
                                        :class="selectedSize === '{{ $size['label'] }}' ? 'bg-[#911c27] text-white border-[#911c27] shadow-lg shadow-[#911c27]/20' : 'bg-white text-gray-700 border-gray-200 hover:border-gray-400'"
                                        class="flex-1 py-3.5 rounded-2xl border-2 font-bold text-sm transition-all duration-200">
                                    {{ $size['label'] }}
                                    <span class="block text-xs font-normal opacity-70 mt-0.5">{{ $size['cm'] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Adet + Sepet --}}
                <div class="flex items-center gap-3 mb-4">
                    <div class="flex items-center border-2 border-gray-200 rounded-2xl overflow-hidden h-14 bg-white" :class="$wire.stock === 0 ? 'opacity-50 pointer-events-none' : ''">
                        <button @click="if(quantity > 1) quantity--"
                                class="px-4 h-full text-gray-500 hover:text-[#911c27] hover:bg-gray-50 transition-colors font-black text-xl">−</button>
                        <span class="w-10 text-center font-black text-gray-900 text-lg" x-text="quantity"></span>
                        <button @click="if(quantity < $wire.stock) quantity++"
                                class="px-4 h-full text-gray-500 hover:text-[#911c27] hover:bg-gray-50 transition-colors font-black text-xl"
                                :disabled="quantity >= $wire.stock"
                                :class="quantity >= $wire.stock ? 'opacity-30 cursor-not-allowed hover:text-gray-500 hover:bg-transparent' : ''">+</button>
                    </div>

                    <button @click="handleAddToCart()"
                            :disabled="$wire.stock === 0 || addedToCart"
                            :class="[
                                addedToCart ? 'bg-green-600 shadow-green-200' : 'bg-[#911c27] shadow-[#911c27]/25',
                                $wire.stock === 0 ? 'opacity-50 cursor-not-allowed hover:-translate-y-0 hover:brightness-100' : 'hover:brightness-90 hover:-translate-y-0.5 active:scale-[0.97] active:shadow-md'
                            ]"
                            class="flex-1 h-14 text-white rounded-2xl font-bold text-base shadow-lg
                                   transition-all duration-200 flex items-center justify-center gap-2.5">
                        <template x-if="!addedToCart && $wire.stock > 0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </template>
                        <template x-if="addedToCart">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </template>
                        <template x-if="$wire.stock === 0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </template>
                        <span x-text="$wire.stock === 0 ? 'Stok Tükendi' : (addedToCart ? 'Sepete Eklendi!' : 'Sepete Ekle')"></span>
                    </button>

                    <button class="w-14 h-14 border-2 border-gray-200 rounded-2xl flex items-center justify-center text-gray-400 hover:text-red-500 hover:border-red-400 transition-all duration-200 group">
                        <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </button>
                </div>

                {{-- Ücretsiz kargo bilgisi --}}
                <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100 flex items-center gap-3 mb-8">
                    <div class="w-9 h-9 bg-white rounded-xl flex items-center justify-center border border-gray-200 shrink-0">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-900">Ücretsiz Kargo</p>
                        <p class="text-xs text-gray-500">14:00'a kadar verilen siparişler aynı gün kargoya verilir.</p>
                    </div>
                </div>

                {{-- Akordeon: Özellikler + Bakım --}}
                <div class="divide-y divide-gray-100 border border-gray-100 rounded-2xl overflow-hidden">
                    <div>
                        <button @click="activeTab = activeTab === 'ozellikler' ? '' : 'ozellikler'"
                                class="w-full px-5 py-4 flex items-center justify-between hover:bg-gray-50 transition-colors text-left">
                            <span class="font-bold text-sm text-gray-900">Ürün Özellikleri</span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="activeTab === 'ozellikler' ? 'rotate-180 text-[#911c27]' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="activeTab === 'ozellikler'" x-collapse class="px-5 pb-4">
                            <ul class="space-y-2">
                                @foreach($product['features'] as $feat)
                                    <li class="flex items-start gap-2 text-sm text-gray-600">
                                        <svg class="w-4 h-4 text-[#911c27] mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        {{ $feat }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div>
                        <button @click="activeTab = activeTab === 'bakim' ? '' : 'bakim'"
                                class="w-full px-5 py-4 flex items-center justify-between hover:bg-gray-50 transition-colors text-left">
                            <span class="font-bold text-sm text-gray-900">Bakım Talimatları</span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="activeTab === 'bakim' ? 'rotate-180 text-[#911c27]' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="activeTab === 'bakim'" x-collapse class="px-5 pb-4">
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $product['care'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


