

<section class="py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-[#111111] mb-4">Kategorilere Göz Atın</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Her yaşa uygun eğitici, eğlendirici ve ilham verici oyuncak koleksiyonumuzu keşfedin.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Category 1 -->
            <a href="{{ route('products') }}" class="group relative block h-80 rounded-2xl overflow-hidden shadow-lg">
                <img src="/images/instagramResimleri/iku-destek-hediye.jpg" alt="Hediyelik" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent transition-opacity duration-300"></div>
                <div class="absolute bottom-0 left-0 p-6 w-full text-white">
                    <h3 class="text-2xl font-bold mb-1 group-hover:text-[#911c27] transition-colors">Hediyelik</h3>
                    <p class="text-sm text-gray-200 opacity-0 transform translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">Sevdiklerinizi Mutlu Edin</p>
                </div>
            </a>

            <!-- Category 2 -->
            <a href="{{ route('application') }}" class="group relative block h-80 rounded-2xl overflow-hidden shadow-lg">
                <img src="/images/instagramResimleri/daphne-ozel-tasarim.webp" alt="Özel Tasarım" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent transition-opacity duration-300"></div>
                <div class="absolute bottom-0 left-0 p-6 w-full text-white">
                    <h3 class="text-2xl font-bold mb-1 group-hover:text-[#911c27] transition-colors">Özel Tasarım</h3>
                    <p class="text-sm text-gray-200 opacity-0 transform translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">İhtiyacınıza Uygun Tasarımlar</p>
                </div>
            </a>

            <!-- Category 3 -->
            <a href="{{ route('application') }}" class="group relative block h-80 rounded-2xl overflow-hidden shadow-lg">
                <img src="/images/instagramResimleri/yeniden-baslamak.jpg" alt="Kişiye Özel" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" style="object-position: center top;">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent transition-opacity duration-300"></div>
                <div class="absolute bottom-0 left-0 p-6 w-full text-white">
                    <h3 class="text-2xl font-bold mb-1 group-hover:text-[#911c27] transition-colors">Kişiye Özel</h3>
                    <p class="text-sm text-gray-200 opacity-0 transform translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">Size Özel Dokunuşlar</p>
                </div>
            </a>

            <!-- Category 4 -->
            <a href="{{ route('products') }}" class="group relative block h-80 rounded-2xl overflow-hidden shadow-lg">
                <img src="/images/instagramResimleri/premium-hediye-2.jpg" alt="Mezuniyet & Kurumsal" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent transition-opacity duration-300"></div>
                <div class="absolute bottom-0 left-0 p-6 w-full text-white">
                    <h3 class="text-2xl font-bold mb-1 group-hover:text-[#911c27] transition-colors">Premium Serisi</h3>
                    <p class="text-sm text-gray-200 opacity-0 transform translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">Unutulmaz Anılar</p>
                </div>
            </a>
        </div>
    </div>
</section>
