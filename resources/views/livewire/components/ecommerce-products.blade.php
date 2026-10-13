

<section class="py-16">
    <style>@media (hover: none) { .featured-cart-action { transform: translateY(0); } }</style>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-10">
            <div>
                <h2 class="text-3xl font-bold text-[#111111] mb-2">Öne Çıkan Ürünler</h2>
                <p class="text-gray-500">IkuToys koleksiyonunun en çok sevilen ve tercih edilen parçaları.</p>
            </div>
            <a href="{{ route('products') }}" class="hidden sm:inline-block text-[#911c27] font-semibold hover:text-[#6d1416] transition-colors">
                Tüm Koleksiyonu Gör &rarr;
            </a>
        </div>

        @error('cart') <p role="alert" class="text-red-600 mb-4">{{ $message }}</p> @enderror
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach ($featuredProducts as $featured)
            @php($mainImage = $featured->images->firstWhere('is_main', true)?->image_path ?? $featured->images->first()?->image_path ?? '/images/instagramResimleri/iku-marka-yuzu-2.jpg')
            <div wire:key="featured-{{ $featured->id }}" class="group flex flex-col bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300">
                <div class="relative w-full h-64 bg-gray-100 overflow-hidden">
                    <span class="absolute top-3 left-3 bg-[#111] text-white text-xs font-bold px-2 py-1 rounded z-10">{{ $featured->stock > 0 ? 'KOLEKSİYON' : 'TÜKENDİ' }}</span>
                    <img src="{{ $mainImage }}" alt="{{ $featured->name }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <button type="button" wire:click="toggleFavorite({{ $featured->id }})" aria-label="Favorilere ekle veya çıkar" aria-pressed="{{ in_array($featured->id, session('favorites', [])) ? 'true' : 'false' }}" style="{{ in_array($featured->id, session('favorites', [])) ? 'color: #911c27' : '' }}" class="absolute top-3 right-3 bg-white p-2 rounded-full shadow-md text-gray-400 hover:text-red-500 transition-colors z-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </button>
                    <!-- Quick Add Overlay -->
                    <div class="featured-cart-action absolute inset-x-0 bottom-0 bg-white/90 backdrop-blur-sm p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-in-out">
                        <button type="button" wire:click="addToCart({{ $featured->id }})" wire:loading.attr="disabled" @disabled($featured->stock < 1) class="w-full bg-[#111] text-white font-bold py-2 rounded hover:bg-[#911c27] transition-colors">Sepete Ekle</button>
                    </div>
                </div>
                <div class="p-5 flex-1 flex flex-col">
                    <div class="text-xs text-gray-400 mb-1">{{ $featured->category->name ?? 'Koleksiyon' }}</div>
                    <a href="{{ route('product-detail', $featured->slug) }}" class="text-lg font-bold text-[#111111] hover:text-[#911c27] transition-colors mb-2 line-clamp-2">{{ $featured->name }}</a>
                    <div class="mt-auto flex items-center justify-between">
                        <span class="text-xl font-bold text-[#111111]">₺{{ number_format($featured->price, 2, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            @endforeach
        </div>

        <div class="mt-10 text-center sm:hidden">
            <a href="{{ route('products') }}" class="inline-block border-2 border-[#111] text-[#111] font-bold py-3 px-8 rounded-full hover:bg-[#111] hover:text-white transition-colors">
                Tüm Koleksiyonu Gör
            </a>
        </div>
    </div>
</section>
