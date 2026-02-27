@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-normal text-gray-800 mb-6">Site Ayarları</h1>

    <div class="bg-white shadow-sm rounded border-t-[3px] border-blue-500" x-data="{ tab: 'genel' }">
        <div class="flex border-b border-gray-200 bg-gray-50 overflow-x-auto">
            <button @click="tab = 'genel'" :class="{ 'bg-white border-b-2 border-blue-500 text-blue-600 font-semibold': tab === 'genel' }" class="px-6 py-3 text-gray-600 hover:text-blue-500 transition-colors focus:outline-none whitespace-nowrap">
                <i class="fa-solid fa-globe mr-2"></i> Genel Ayarlar
            </button>
            <button @click="tab = 'seo'" :class="{ 'bg-white border-b-2 border-blue-500 text-blue-600 font-semibold': tab === 'seo' }" class="px-6 py-3 text-gray-600 hover:text-blue-500 transition-colors focus:outline-none whitespace-nowrap">
                <i class="fa-solid fa-search mr-2"></i> SEO Ayarları
            </button>
            <button @click="tab = 'smtp'" :class="{ 'bg-white border-b-2 border-blue-500 text-blue-600 font-semibold': tab === 'smtp' }" class="px-6 py-3 text-gray-600 hover:text-blue-500 transition-colors focus:outline-none whitespace-nowrap">
                <i class="fa-solid fa-envelope mr-2"></i> SMTP (Mail)
            </button>
        </div>

        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            
            <div x-show="tab === 'genel'" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Site Adı</label>
                    <input type="text" name="site_adi" value="{{ $settings['site_adi'] ?? '' }}" class="w-full border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Site Logosu Yükle</label>
                    <div class="flex items-center gap-4">
                        @if(!empty($settings['site_logo']))
                            <img src="{{ asset($settings['site_logo']) }}" alt="Logo" class="w-16 h-16 object-cover rounded shadow-sm border">
                        @endif
                        <input type="file" name="site_logo" accept="image/*" class="w-full border-gray-300 rounded shadow-sm bg-white p-1">
                    </div>
                </div>
                <div class="pt-4 border-t mt-4">
    <h3 class="text-lg font-bold text-gray-700 mb-4"><i class="fa-solid fa-crosshairs text-blue-500 mr-2"></i>Hedef Sınav Ayarları</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Hedef Sınav Adı</label>
            <input type="text" name="sinav_adi" value="{{ $settings['sinav_adi'] ?? 'Sınav' }}" class="w-full border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Örn: KPSS 2026, YKS 2025">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Sınav Tarihi</label>
            <input type="date" name="sinav_tarihi" value="{{ $settings['sinav_tarihi'] ?? '' }}" class="w-full border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
    </div>
</div>
            </div>

            <div x-show="tab === 'seo'" style="display: none;" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                    <input type="text" name="seo_title" value="{{ $settings['seo_title'] ?? '' }}" class="w-full border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                    <textarea name="seo_desc" rows="3" class="w-full border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ $settings['seo_desc'] ?? '' }}</textarea>
                </div>
            </div>

            <div x-show="tab === 'smtp'" style="display: none;" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mail Host</label>
                        <input type="text" name="smtp_host" value="{{ $settings['smtp_host'] ?? '' }}" class="w-full border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mail Port</label>
                        <input type="text" name="smtp_port" value="{{ $settings['smtp_port'] ?? '' }}" class="w-full border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mail Username</label>
                    <input type="text" name="smtp_user" value="{{ $settings['smtp_user'] ?? '' }}" class="w-full border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mail Password</label>
                    <input type="password" name="smtp_pass" value="{{ $settings['smtp_pass'] ?? '' }}" class="w-full border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>

            <div class="mt-6 border-t pt-4">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow transition-colors">
                    <i class="fa-solid fa-save mr-2"></i> Ayarları Kaydet
                </button>
            </div>
        </form>
    </div>
@endsection