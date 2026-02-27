<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $global_settings['site_adi'] ?? 'Sistem Yönetimi' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/htmx.org@1.9.10"></script>
</head>
<body class="bg-gray-100 font-sans hold-transition sidebar-mini" hx-boost="true">
    <div class="flex h-screen overflow-hidden">

        <aside class="w-64 bg-gray-900 text-gray-300 flex flex-col shadow-lg z-20 transition-all duration-300">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-6 py-4 border-b border-gray-700 hover:text-white transition-colors">
                @if(!empty($global_settings['site_logo']))
                    <img src="{{ asset($global_settings['site_logo']) }}" alt="Logo" class="w-8 h-8 rounded bg-white p-0.5 object-cover">
                @else
                    <i class="fa-solid fa-globe text-blue-400 text-xl"></i>
                @endif
                <span class="text-xl font-semibold text-white tracking-wide truncate">
                    {{ $global_settings['site_adi'] ?? 'Sistem Yönetimi' }}
                </span>
            </a>
            
            <nav class="flex-1 overflow-y-auto py-4">
                <ul class="space-y-1">
                    <li class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 mt-2">Ana Menü</li>
                    <li>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-6 py-2.5 transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white border-l-4 border-blue-300' : 'hover:bg-gray-800 hover:text-white border-l-4 border-transparent' }}">
                            <i class="fa-solid fa-tachometer-alt w-5 text-center"></i> <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('kpss.index') }}" class="flex items-center gap-3 px-6 py-2.5 transition-colors {{ request()->routeIs('kpss.*') ? 'bg-blue-600 text-white border-l-4 border-blue-300' : 'hover:bg-gray-800 hover:text-white border-l-4 border-transparent' }}">
                            <i class="fa-solid fa-book w-5 text-center"></i> <span>KPSS Çalışmaları</span>
                        </a>
                    </li>
                    <li class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 mt-4">Sistem</li>
                    <li>
                        <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-6 py-2.5 transition-colors {{ request()->routeIs('settings.*') ? 'bg-blue-600 text-white border-l-4 border-blue-300' : 'hover:bg-gray-800 hover:text-white border-l-4 border-transparent' }}">
                            <i class="fa-solid fa-cogs w-5 text-center"></i> <span>Site Ayarları</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-14 bg-white border-b border-gray-200 flex items-center justify-between px-6 z-10 shadow-sm">
                <div class="flex items-center gap-4">
                    <button class="text-gray-500 hover:text-gray-700 focus:outline-none">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <span class="text-sm font-medium text-gray-600 hidden md:block">
                        Merhaba, {{ Auth::user()->name ?? 'Kullanıcı' }}
                    </span>
                </div>
                
                <div class="flex items-center gap-4">
                    <form method="POST" action="{{ route('logout') }}" class="m-0" hx-boost="false">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-red-500 transition-colors text-sm font-medium flex items-center gap-2">
                            Çıkış Yap <i class="fa-solid fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6" id="main-content">
                @yield('content')
            </main>
        </div>
    </div>

    @if(session('success') || session('error') || $errors->any())
        <div x-data="{ show: true }" 
             x-init="setTimeout(() => show = false, 4000)" 
             x-show="show" 
             x-transition:enter="transition ease-out duration-500 transform"
             x-transition:enter-start="opacity-0 translate-y-[-50px] scale-90"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-300 transform"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-[-50px] scale-90"
             class="fixed top-10 left-1/2 transform -translate-x-1/2 z-[9999] flex flex-col gap-3 items-center">
            
            @if(session('success'))
                <div class="bg-green-500/20 backdrop-blur-md border border-green-500/30 px-6 py-4 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.12)] flex items-center gap-5 min-w-[350px]">
                    <div class="bg-green-500/30 p-3 rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-check text-2xl text-green-700"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-bold text-lg text-green-800">Başarılı!</span>
                        <span class="text-sm font-medium text-green-700">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div class="bg-red-500/20 backdrop-blur-md border border-red-500/30 px-6 py-4 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.12)] flex items-center gap-5 min-w-[350px]">
                    <div class="bg-red-500/30 p-3 rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-xmark text-2xl text-red-700"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-bold text-lg text-red-800">Hata!</span>
                        <span class="text-sm font-medium text-red-700">{{ session('error') ?? $errors->first() }}</span>
                    </div>
                </div>
            @endif
        </div>
    @endif
</body>
</html>