<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $global_settings['site_adi'] ?? 'Yönetim Paneli' }} | Giriş</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md px-4">
        
<div class="text-center mb-6">
    <a href="/" class="flex flex-col items-center gap-3 text-gray-700 hover:text-blue-600 transition-colors">
        @if(!empty($global_settings['site_logo']))
            <img src="{{ asset($global_settings['site_logo']) }}" alt="Logo" class="w-20 h-20 object-cover rounded shadow-sm bg-white p-1 border">
        @else
            <div class="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center shadow-lg">
                <i class="fa-solid fa-globe text-white text-4xl"></i>
            </div>
        @endif
        
        <span class="text-3xl font-normal tracking-wide"><b>{{ $global_settings['site_adi'] ?? 'Sistem Yönetimi' }}</b></span>
    </a>
</div>

        <div class="bg-white shadow-lg rounded border-t-4 border-blue-500">
            <div class="p-8">
                {{ $slot }}
            </div>
        </div>

    </div>
</body>
</html>