<x-guest-layout>
    <p class="text-center text-gray-500 mb-6 text-sm">Oturum açmak için bilgilerinizi girin</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <div class="relative">
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="E-posta Adresi" class="w-full border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 pl-4 pr-10 py-2">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                    <i class="fa-solid fa-envelope"></i>
                </div>
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-xs" />
        </div>

        <div>
            <div class="relative">
                <input id="password" type="password" name="password" required placeholder="Şifre" class="w-full border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 pl-4 pr-10 py-2">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                    <i class="fa-solid fa-lock"></i>
                </div>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-xs" />
        </div>

        <div class="flex items-center justify-between pt-2">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                <span class="ml-2 text-sm text-gray-600 font-medium">Beni Hatırla</span>
            </label>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow transition-colors">
                Giriş Yap <i class="fa-solid fa-sign-in-alt ml-1"></i>
            </button>
        </div>
    </form>

    <div class="mt-8 pt-4 border-t border-gray-100 text-center text-sm flex flex-col gap-2">
        @if (Route::has('password.request'))
            <a class="text-gray-500 hover:text-blue-600 transition-colors" href="{{ route('password.request') }}">Şifremi Unuttum</a>
        @endif
        <a class="text-gray-500 hover:text-blue-600 transition-colors" href="{{ route('register') }}">Sisteme kayıtlı değil misin? <b>Kayıt Ol</b></a>
    </div>
</x-guest-layout>