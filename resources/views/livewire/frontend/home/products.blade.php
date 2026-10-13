<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new
#[Layout('components.layouts.frontend')]
class extends Component {
    public string $sortBy = 'newest';
    public array $selectedCategories = [];
    public array $stock = [];

    public function mount(): void
    {
        $this->stock = \App\Models\Product::active()->pluck('stock', 'id')->all();
    }

    public function getProductsProperty(): array
    {
        $all = \App\Models\Product::with('images', 'category')->active()->get();
        
        $products = [];
        foreach ($all as $p) {
            $img = $p->images->firstWhere('is_main', true)?->image_path ?? $p->images->first()?->image_path ?? '';
            $products[] = [
                'id' => $p->id,
                'slug' => $p->slug,
                'name' => $p->name,
                'category' => $p->category->name ?? 'Genel',
                'price' => $p->price,
                'old_price' => $p->discount_price,
                'badge' => $p->stock < 5 ? 'Son Ürünler' : null,
                'rating' => 5, // Varsayılan veya modelden
                'reviews' => 10,
                'image' => $img,
                'sub' => $p->description,
                'stock' => $p->stock,
            ];
        }

        $filtered = empty($this->selectedCategories)
            ? $products
            : array_values(array_filter($products, fn($p) => in_array($p['category'], $this->selectedCategories)));

        if ($this->sortBy === 'price_asc') usort($filtered, fn($a, $b) => $a['price'] - $b['price']);
        elseif ($this->sortBy === 'price_desc') usort($filtered, fn($a, $b) => $b['price'] - $a['price']);

        return $filtered;
    }

    public function addToCart(int $productId, int $quantity): array
    {
        try {
            app(\App\Services\Cart::class)->add($productId, $quantity);
            $this->dispatch('cart-updated');
            return ['success' => true];
        } catch (\Illuminate\Validation\ValidationException $e) {
            return ['success' => false, 'message' => $e->validator->errors()->first()];
        }
    }

    public function toggleCategory(string $cat): void
    {
        if (in_array($cat, $this->selectedCategories)) {
            $this->selectedCategories = array_values(array_filter($this->selectedCategories, fn($c) => $c !== $cat));
        } else {
            $this->selectedCategories[] = $cat;
        }
    }

    public function clearFilters(): void { $this->selectedCategories = []; }
}; ?>

<div class="bg-white min-h-screen font-sans pt-20 text-gray-900"
     x-data="{
        modal: { open: false, productId: null, productName: '', productPrice: 0, productImage: '', maxStock: 0, qty: 1, adding: false, done: false, error: '' },
        openModal(id, name, price, image, stock) {
            this.modal = { open: true, productId: id, productName: name, productPrice: price, productImage: image, maxStock: stock, qty: 1, adding: false, done: false, error: '' };
        },
        increment() { if (this.modal.qty < this.modal.maxStock) this.modal.qty++; },
        decrement() { if (this.modal.qty > 1) this.modal.qty--; },
        async confirmAdd() {
            this.modal.adding = true;
            this.modal.error = '';
            const result = await $wire.addToCart(this.modal.productId, this.modal.qty);
            this.modal.adding = false;
            if (result.success) {
                this.modal.done = true;
                window.dispatchEvent(new CustomEvent('open-cart'));
                setTimeout(() => { this.modal.open = false; }, 1200);
            } else {
                this.modal.error = result.message;
            }
        }
     }"
     @keydown.escape.window="modal.open = false">

    {{-- ══════════════════════════════════════
         ADET SEÇİM MODALİ
    ══════════════════════════════════════ --}}
    <div x-show="modal.open" x-cloak
         class="fixed inset-0 z-[200] flex items-center justify-center p-4"
         x-transition:enter="transition duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="modal.open = false"></div>

        {{-- Modal kutusu --}}
        <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-sm overflow-hidden"
             x-transition:enter="transition duration-250"
             x-transition:enter-start="opacity-0 scale-90 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-90">

            {{-- Başarı state --}}
            <div x-show="modal.done" class="p-10 text-center">
                <div class="flex items-center justify-center w-20 h-20 mx-auto mb-4 bg-green-50 rounded-full">
                    <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p class="text-lg font-black text-gray-900">Sepete Eklendi!</p>
                <p class="text-sm text-gray-400 mt-1">Sepet güncelleniyor...</p>
            </div>

            {{-- Normal state --}}
            <div x-show="!modal.done">
                {{-- Ürün görseli + gradient --}}
                <div class="relative h-44 overflow-hidden">
                    <img :src="modal.productImage" :alt="modal.productName"
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 right-4">
                        <p class="text-white font-black text-base leading-tight" x-text="modal.productName"></p>
                        <p class="text-white/70 text-sm mt-0.5">₺<span x-text="modal.productPrice.toLocaleString('tr-TR')"></span> / adet</p>
                    </div>
                    <button @click="modal.open = false"
                            class="absolute top-3 right-3 bg-white/20 hover:bg-white/30 text-white rounded-full w-8 h-8 flex items-center justify-center backdrop-blur-sm transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="p-6">
                    {{-- Stok bilgisi --}}
                    <div class="flex items-center justify-between mb-5">
                        <p class="text-sm font-semibold text-gray-600">Kaç adet eklemek istersiniz?</p>
                        <span class="text-xs font-bold text-gray-400 bg-gray-50 rounded-lg px-2.5 py-1.5">
                            Stok: <span class="text-gray-700" x-text="modal.maxStock"></span>
                        </span>
                    </div>

                    {{-- Adet seçici --}}
                    <div class="flex items-center justify-center gap-4 mb-5">
                        <button @click="decrement()"
                                :disabled="modal.qty <= 1"
                                class="w-11 h-11 rounded-2xl border-2 border-gray-200 flex items-center justify-center text-xl font-black text-gray-700 hover:border-[#911c27] hover:text-[#911c27] disabled:opacity-30 disabled:cursor-not-allowed transition-all active:scale-90">
                            −
                        </button>

                        <div class="relative">
                            <input type="number" x-model.number="modal.qty"
                                   :min="1" :max="modal.maxStock"
                                   @change="modal.qty = Math.max(1, Math.min(modal.maxStock, modal.qty))"
                                   class="w-20 h-14 text-center text-2xl font-black text-gray-900 border-2 border-gray-200 rounded-2xl focus:border-[#911c27] focus:outline-none transition-colors">
                        </div>

                        <button @click="increment()"
                                :disabled="modal.qty >= modal.maxStock"
                                class="w-11 h-11 rounded-2xl border-2 border-gray-200 flex items-center justify-center text-xl font-black text-gray-700 hover:border-[#911c27] hover:text-[#911c27] disabled:opacity-30 disabled:cursor-not-allowed transition-all active:scale-90">
                            +
                        </button>
                    </div>

                    {{-- Toplam fiyat --}}
                    <div class="bg-[#fdf0ee] rounded-2xl px-4 py-3 flex items-center justify-between mb-5">
                        <span class="text-sm font-semibold text-gray-600">Toplam</span>
                        <span class="text-xl font-black text-[#911c27]">₺<span x-text="(modal.productPrice * modal.qty).toLocaleString('tr-TR')"></span></span>
                    </div>

                    {{-- Hata mesajı --}}
                    <div x-show="modal.error" x-cloak
                         class="bg-red-50 border border-red-200 text-red-700 text-sm font-semibold rounded-xl px-4 py-3 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span x-text="modal.error"></span>
                    </div>

                    {{-- Onayla Butonu --}}
                    <button @click="confirmAdd()"
                            :disabled="modal.adding || modal.maxStock === 0"
                            class="w-full bg-[#911c27] text-white font-black rounded-2xl py-4 text-base
                                   shadow-lg shadow-[#911c27]/25
                                   hover:bg-[#6d1416] hover:shadow-xl hover:shadow-[#911c27]/30 hover:-translate-y-0.5
                                   active:scale-[0.97] active:shadow-md
                                   disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0
                                   transition-all duration-200 flex items-center justify-center gap-3">
                        <template x-if="modal.adding">
                            <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                        </template>
                        <template x-if="!modal.adding">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </template>
                        <span x-text="modal.adding ? 'Ekleniyor...' : (modal.maxStock === 0 ? 'Stokta Yok' : 'Sepete Ekle')"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- SAYFA BAŞLIĞI --}}
    <div class="border-b border-gray-100 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
                <div>
                    <p class="text-xs font-bold text-[#911c27] uppercase tracking-[0.3em] mb-2">
                        Anasayfa / Ürünlerimiz
                    </p>
                    <h1 class="text-4xl md:text-5xl font-black text-gray-900 tracking-tight leading-none">
                        El Yapımı<br>
                        <span class="text-[#911c27]">Iku Oyuncakları</span>
                    </h1>
                    <p class="mt-3 text-gray-500 font-medium max-w-md">
                        Sevgiyle üretilen, her biri özel ve benzersiz peluş oyuncaklar.
                        İsteğe göre kişiselleştirilebilir.
                    </p>
                </div>

            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-10">
        <div class="flex gap-10">

            {{-- SOL FİLTRE --}}
            <aside class="hidden lg:block w-56 shrink-0">
                <div class="sticky top-28">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xs font-black text-gray-400 uppercase tracking-[0.25em]">Kategoriler</h2>
                        @if(!empty($selectedCategories))
                            <button wire:click="clearFilters" class="text-xs text-[#911c27] font-bold hover:underline">Temizle</button>
                        @endif
                    </div>

                    <nav class="space-y-1">
                        @php $cats = [
                            'Özel Koleksiyon' => ['icon' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>', 'count' => 3],
                            'Mezuniyet'       => ['icon' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>', 'count' => 1],
                            'Özel Gün'        => ['icon' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/><line x1="12" y1="12" x2="12" y2="17" stroke-linecap="round" stroke-width="2"/><line x1="9.5" y1="14.5" x2="14.5" y2="14.5" stroke-linecap="round" stroke-width="2"/></svg>', 'count' => 3],
                            'Premium'         => ['icon' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>', 'count' => 2],
                        ]; @endphp
                        @foreach($cats as $catName => $meta)
                            <button wire:click="toggleCategory('{{ $catName }}')"
                                    class="group w-full flex items-center justify-between py-3 px-4 rounded-xl text-sm font-semibold transition-all duration-200
                                        {{ in_array($catName, $selectedCategories) ? 'bg-[#911c27] text-white shadow-lg shadow-[#911c27]/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                                <span class="flex items-center gap-2">{!! $meta['icon'] !!}{{ $catName }}</span>
                                <span class="text-xs {{ in_array($catName, $selectedCategories) ? 'text-white/60' : 'text-gray-400' }}">{{ $meta['count'] }}</span>
                            </button>
                        @endforeach
                    </nav>


                </div>
            </aside>

            {{-- ÜRÜN ALANI --}}
            <div class="flex-1 min-w-0">

                {{-- Üst Bar --}}
                <div class="flex items-center justify-between mb-8">
                    <p class="text-sm text-gray-400 font-medium">
                        <span class="text-gray-900 font-black text-base">{{ count($this->products) }}</span> ürün listeleniyor
                    </p>
                    <select wire:model.live="sortBy"
                            class="text-sm font-semibold text-gray-700 bg-transparent border-0 cursor-pointer focus:outline-none focus:ring-0 pr-6">
                        <option value="newest">En Yeni</option>
                        <option value="price_asc">Fiyat: Artan</option>
                        <option value="price_desc">Fiyat: Azalan</option>
                    </select>
                </div>

                @if(count($this->products) > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                        @foreach($this->products as $product)
                            {{-- Standart Kart --}}
                            <div class="group relative bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-gray-200 hover:shadow-xl transition-all duration-300 hover:-translate-y-0.5 flex flex-col">
                                <a href="{{ route('product-detail', $product['slug']) }}".hover class="block relative overflow-hidden bg-gray-50" style="aspect-ratio:4/3">
                                    <img src="{{ $product['image'] }}"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                         alt="{{ $product['name'] }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <div class="hidden w-full h-full items-center justify-center bg-[#fdf0ee] absolute inset-0">
                                        <div class="text-5xl">🧸</div>
                                    </div>
                                    @if($product['badge'])
                                        <span class="absolute top-3 left-3 bg-[#911c27] text-white text-[10px] font-black px-2.5 py-1 rounded-full tracking-wide uppercase z-10">{{ $product['badge'] }}</span>
                                    @endif
                                    {{-- Stok tükeniyor uyarısı --}}
                                    @if($product['stock'] > 0 && $product['stock'] <= 3)
                                        <span class="absolute bottom-2 right-2 bg-amber-500 text-white text-[9px] font-black px-2 py-1 rounded-full z-10">Son {{ $product['stock'] }} adet!</span>
                                    @endif
                                </a>

                                <div class="p-4 flex flex-col flex-1">
                                    <p class="text-[10px] font-black text-[#911c27] uppercase tracking-[0.2em] mb-1">{{ $product['category'] }}</p>
                                    <h3 class="font-bold text-gray-900 text-sm leading-snug mb-1 group-hover:text-[#911c27] transition-colors">{{ $product['name'] }}</h3>
                                    <p class="text-xs text-gray-400 mb-3">{{ $product['sub'] }}</p>

                                    {{-- Fiyat + Sepet Butonu --}}
                                    <div class="mt-auto flex items-center justify-between gap-2 pt-3 border-t border-gray-50">
                                        <div>
                                            @if($product['old_price'])
                                                <span class="text-xs text-gray-400 line-through block">₺{{ number_format($product['old_price'], 0, ',', '.') }}</span>
                                            @endif
                                            <span class="text-base font-black text-gray-900">₺{{ number_format($product['price'], 0, ',', '.') }}</span>
                                        </div>

                                        @if($product['stock'] > 0)
                                            <button
                                                @click="openModal({{ $product['id'] }}, '{{ addslashes($product['name']) }}', {{ $product['price'] }}, '{{ $product['image'] }}', {{ $product['stock'] }})"
                                                class="flex items-center gap-1.5 bg-[#911c27] text-white text-xs font-bold rounded-xl px-3 py-2.5
                                                       shadow-md shadow-[#911c27]/20
                                                       hover:bg-[#6d1416] hover:shadow-lg hover:shadow-[#911c27]/30 hover:-translate-y-0.5
                                                       active:scale-[0.93] active:shadow-sm active:bg-[#5a1010]
                                                       transition-all duration-150 shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                                Ekle
                                            </button>
                                        @else
                                            <span class="text-xs font-bold text-gray-400 bg-gray-100 rounded-xl px-3 py-2.5 shrink-0">Tükendi</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-32 text-center">
                        <div class="text-7xl mb-5">🧸</div>
                        <p class="text-gray-400 font-semibold text-lg mb-2">Bu kategoride ürün bulunamadı.</p>
                        <button wire:click="clearFilters" class="text-sm text-[#911c27] font-bold hover:underline">Tüm ürünleri göster</button>
                    </div>
                @endif


            </div>
        </div>
    </div>
</div>


