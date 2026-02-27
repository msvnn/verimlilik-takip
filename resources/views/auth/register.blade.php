<x-guest-layout>
    <p class="text-center text-gray-500 mb-6 text-sm">Yeni bir hesap oluşturun</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <div class="relative">
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Adınız Soyadınız" class="w-full border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 pl-4 pr-10 py-2">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                    <i class="fa-solid fa-user"></i>
                </div>
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-xs" />
        </div>

        <div>
            <div class="relative">
                <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="E-posta Adresi" class="w-full border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 pl-4 pr-10 py-2">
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

        <div>
            <div class="relative">
                <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Şifreyi Tekrar Girin" class="w-full border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500 pl-4 pr-10 py-2">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                    <i class="fa-solid fa-check-circle"></i>
                </div>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500 text-xs" />
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow transition-colors">
                Kayıt Ol <i class="fa-solid fa-user-plus ml-1"></i>
            </button>
        </div>
    </form>

    <div class="mt-6 pt-4 border-t border-gray-100 text-center text-sm">
        <a class="text-gray-500 hover:text-blue-600 transition-colors" href="{{ route('login') }}">
            Zaten bir hesabın var mı? <b>Giriş Yap</b>
        </a>
    </div>
</x-guest-layout>