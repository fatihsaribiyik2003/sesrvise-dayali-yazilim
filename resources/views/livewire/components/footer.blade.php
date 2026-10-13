<?php

use Livewire\Volt\Component;

new class extends Component {
}; ?>

<div id="contact" class="w-full">
    <footer class="w-full pt-16 pb-0">
        <!-- Thick, longer divider for footer -->
        <div class="w-64 h-1.5 bg-gray-300 mx-auto mb-16 rounded-full"></div>
        
        <!-- Logo -->
        <div class="flex justify-center mb-16">
            <a href="/".hover aria-label="Anasayfa" class="inline-block select-none">
                <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-[#911c27]">IkuToys</h1>
            </a>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Kurumsal -->
                <div>
                    <h3 class="text-sm font-bold text-gray-900 mb-6 uppercase tracking-wider">Kurumsal</h3>
                    <ul class="space-y-4 text-[13px] text-gray-500">
                        <li><a href="{{ route('about-us') }}" class="hover:text-[#911c27] transition-colors">Hakkımızda</a></li>
                        <li><span class="hover:text-[#911c27] transition-colors">Vizyon & Misyon</span></li>
                        <li><span class="hover:text-[#911c27] transition-colors">Sürdürülebilirlik</span></li>

                        <li><a href="{{ route('home') }}#contact" class="hover:text-[#911c27] transition-colors">İletişim</a></li>
                    </ul>
                </div>

                <!-- Önemli Bilgiler -->
                <div>
                    <h3 class="text-sm font-bold text-gray-900 mb-6 uppercase tracking-wider">Önemli Bilgiler</h3>
                    <ul class="space-y-4 text-[13px] text-gray-500">
                        <li><span class="hover:text-[#911c27] transition-colors">KVKK Başvuru Formu</span></li>
                        <li><a href="{{ route('faqs') }}" class="hover:text-[#911c27] transition-colors">Üyelik & Ödeme</a></li>
                        <li><a href="{{ route('faqs') }}" class="hover:text-[#911c27] transition-colors">Teslimat Koşulları</a></li>
                        <li><span class="hover:text-[#911c27] transition-colors">Kullanım Şartları</span></li>
                        <li><a href="{{ route('faqs') }}" class="hover:text-[#911c27] transition-colors">Değişim & İade</a></li>
                        <li><span class="hover:text-[#911c27] transition-colors">Mesafeli Satış Sözleşmesi</span></li>
                        <li><span class="hover:text-[#911c27] transition-colors">Gizlilik Sözleşmesi</span></li>
                        <li><span class="hover:text-[#911c27] transition-colors">Çerez Yönetimi</span></li>
                    </ul>
                </div>

                <!-- Kategoriler -->
                <div>
                    <h3 class="text-sm font-bold text-gray-900 mb-6 uppercase tracking-wider">Kategoriler</h3>
                    <ul class="space-y-4 text-[13px] text-gray-500">
                        <li><a href="{{ route('products') }}" class="hover:text-[#911c27] transition-colors">Hediyelik Konsept</a></li>
                        <li><a href="{{ route('application') }}" class="hover:text-[#911c27] transition-colors">Özel Tasarım Oyuncaklar</a></li>
                        <li><a href="{{ route('application') }}" class="hover:text-[#911c27] transition-colors">Kişiye Özel</a></li>
                        <li><a href="{{ route('products') }}" class="hover:text-[#911c27] transition-colors">Premium Seri</a></li>
                        <li><a href="{{ route('products') }}" class="hover:text-[#911c27] transition-colors">Yeni Gelenler</a></li>
                        <li><a href="{{ route('products') }}" class="hover:text-[#911c27] transition-colors">Tüm Ürünler</a></li>
                    </ul>
                </div>

                <!-- İletişim & Lokasyon -->
                <div>
                    <h3 class="text-sm font-bold text-gray-900 mb-6 uppercase tracking-wider">İletişim & Lokasyon</h3>
                    
                    <ul class="space-y-3 text-[13px] text-gray-500">
                        <li class="flex items-start gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            <span>{{ config('company.contact.address') }}</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('company.contact.phone')) }}" class="hover:text-[#911c27] transition-colors">{{ config('company.contact.phone') }}</a>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            <a href="mailto:{{ config('company.contact.email') }}" class="hover:text-[#911c27] transition-colors">{{ config('company.contact.email') }}</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Alt Bilgi / Copyright -->
            <div class="mt-16 py-6 flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="text-[12px] text-gray-500">
                    © <?php echo date("Y"); ?> IkuToys. Tüm Hakları Saklıdır.
                </div>
                
                <!-- Ödeme İkonları -->
                <div class="flex items-center gap-2">
                    <div class="w-11 h-7 bg-white border border-gray-200 rounded flex items-center justify-center shadow-sm">
                        <div class="flex">
                            <div class="w-3.5 h-3.5 bg-red-500 rounded-full mix-blend-multiply opacity-90 -mr-1.5"></div>
                            <div class="w-3.5 h-3.5 bg-yellow-400 rounded-full mix-blend-multiply opacity-90"></div>
                        </div>
                    </div>
                    <div class="w-11 h-7 bg-white border border-gray-200 rounded flex items-center justify-center shadow-sm">
                        <span class="text-[9px] font-black text-blue-900 italic tracking-tighter">VISA</span>
                    </div>
                    <div class="w-11 h-7 bg-white border border-gray-200 rounded flex items-center justify-center shadow-sm bg-blue-50">
                        <span class="text-[7px] font-bold text-blue-800">AMEX</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- En Alt Şerit -->
        <div class="w-full bg-white border-t border-gray-100 py-3 text-center">
            <span class="text-[10px] font-semibold text-gray-400 tracking-[0.2em]">FATİH SOFTWARE</span>
        </div>
    </footer>

    <!-- Başa Dön Butonu -->
    <a href="#top" aria-label="Yukarı Çık" 
       class="fixed bottom-8 right-8 w-12 h-12 bg-white border border-gray-200 text-gray-600 rounded-full flex items-center justify-center shadow-md hover:border-[#911c27] hover:text-[#911c27] transition-all duration-300 z-50">
       <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" class="h-6 w-6" fill="currentColor">
        <path d="M342.6 81.4C330.1 68.9 309.8 68.9 297.3 81.4L137.3 241.4C124.8 253.9 124.8 274.2 137.3 286.7C149.8 299.2 170.1 299.2 182.6 286.7L288 181.3L288 552C288 569.7 302.3 584 320 584C337.7 584 352 569.7 352 552L352 181.3L457.4 286.7C469.9 299.2 490.2 299.2 502.7 286.7C515.2 274.2 515.2 253.9 502.7 241.4L342.7 81.4z"/></svg>
    </a>
</div>


