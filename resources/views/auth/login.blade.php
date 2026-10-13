<x-layouts.frontend-inside>
    <div class="bg-gray-50 min-h-screen pt-32 pb-32 flex items-center justify-center font-sans text-gray-900">
        <div class="w-full max-w-md px-4 sm:px-0">
            <div class="bg-white border border-gray-100 shadow-xl rounded-3xl p-8 sm:p-10">
                <div class="flex flex-col items-center mb-8 text-center">
                    <div class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center text-[#911c27] mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" /></svg>
                    </div>
                    <h1 class="text-3xl font-black text-gray-900 tracking-tight">Tekrar Hoşgeldiniz</h1>
                    <p class="text-gray-500 mt-2">Hesabınıza giriş yaparak alışverişe devam edin.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-xl text-center font-medium">
                        {{ __('E-posta veya şifre hatalı.') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">E-posta Adresi</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="ornek@ikutoys.com" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#911c27] focus:ring-2 focus:ring-[#911c27] focus:ring-opacity-50 transition-colors bg-white text-gray-900 placeholder-gray-400" />
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Şifre</label>
                        <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#911c27] focus:ring-2 focus:ring-[#911c27] focus:ring-opacity-50 transition-colors bg-white text-gray-900 placeholder-gray-400" />
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="remember" class="w-5 h-5 rounded border-gray-300 text-[#911c27] focus:ring-[#911c27]">
                            <span class="ml-2 text-sm font-semibold text-gray-600">Beni Hatırla</span>
                        </label>
                        
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm font-semibold text-gray-500 hover:text-[#911c27] transition-colors">
                                Şifremi Unuttum
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="w-full bg-[#911c27] hover:bg-[#6d1416] text-white py-3 rounded-xl text-lg font-bold transition-colors shadow-md hover:shadow-lg">
                        Giriş Yap
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                    <p class="text-sm text-gray-600 font-medium">
                        Hesabınız yok mu? 
                        <a href="{{ route('register') }}".hover class="text-[#911c27] font-bold hover:underline">Hemen Kayıt Olun</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.frontend-inside>
