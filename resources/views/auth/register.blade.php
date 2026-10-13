<x-layouts.frontend-inside>
    <div class="bg-gray-50 min-h-screen pt-32 pb-32 flex items-center justify-center font-sans text-gray-900">
        <div class="w-full max-w-md px-4 sm:px-0">
            <div class="bg-white border border-gray-100 shadow-xl rounded-3xl p-8 sm:p-10">
                <div class="flex flex-col items-center mb-8 text-center">
                    <div class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center text-[#911c27] mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                    </div>
                    <h1 class="text-3xl font-black text-gray-900 tracking-tight">Hesap Oluşturun</h1>
                    <p class="text-gray-500 mt-2">IkuToys ailesine katılıp eşsiz pelüş oyuncaklara ulaşın.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-xl text-center font-medium">
                        {{ __('Lütfen girdiğiniz bilgileri kontrol edin.') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Ad Soyad</label>
                        <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Adınız Soyadınız" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#911c27] focus:ring-2 focus:ring-[#911c27] focus:ring-opacity-50 transition-colors bg-white text-gray-900 placeholder-gray-400" />
                        @error('name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">E-posta Adresi</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="ornek@ikutoys.com" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#911c27] focus:ring-2 focus:ring-[#911c27] focus:ring-opacity-50 transition-colors bg-white text-gray-900 placeholder-gray-400" />
                        @error('email') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Şifre</label>
                        <input type="password" name="password" required autocomplete="new-password" placeholder="••••••••" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#911c27] focus:ring-2 focus:ring-[#911c27] focus:ring-opacity-50 transition-colors bg-white text-gray-900 placeholder-gray-400" />
                        @error('password') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Şifre Tekrarı</label>
                        <input type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#911c27] focus:ring-2 focus:ring-[#911c27] focus:ring-opacity-50 transition-colors bg-white text-gray-900 placeholder-gray-400" />
                    </div>

                    <button type="submit" class="w-full bg-[#911c27] hover:bg-[#6d1416] text-white py-3 rounded-xl text-lg font-bold mt-2 transition-colors shadow-md hover:shadow-lg">
                        Kayıt Ol
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                    <p class="text-sm text-gray-600 font-medium">
                        Zaten bir hesabınız var mı? 
                        <a href="{{ route('login') }}".hover class="text-[#911c27] font-bold hover:underline">Giriş Yapın</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.frontend-inside>
