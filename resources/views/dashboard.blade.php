@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-normal text-gray-800">Dashboard Ana Görünüm</h1>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-blue-500 rounded shadow-sm relative overflow-hidden text-white group">
            <div class="p-4 relative z-10">
                <h3 class="text-4xl font-bold mb-1">{{ $stats['today_typing_speed'] ?? '0' }}</h3>
                <p class="text-blue-100 text-sm uppercase tracking-wide">Klavye Hızı (vuruş/dk)</p>
            </div>
            <i class="fa-solid fa-keyboard absolute -right-2 top-2 text-7xl text-black opacity-10 group-hover:scale-110 transition-transform"></i>
        </div>

        <div class="bg-green-500 rounded shadow-sm relative overflow-hidden text-white group">
            <div class="p-4 relative z-10">
                <h3 class="text-4xl font-bold mb-1">{{ $stats['today_questions'] ?? '0' }}</h3>
                <p class="text-green-100 text-sm uppercase tracking-wide">Bugün Çözülen Soru</p>
            </div>
            <i class="fa-solid fa-check-double absolute -right-2 top-2 text-7xl text-black opacity-10 group-hover:scale-110 transition-transform"></i>
        </div>

        <div class="bg-yellow-500 rounded shadow-sm relative overflow-hidden text-white group">
            <div class="p-4 relative z-10">
                <h3 class="text-4xl font-bold mb-1">{{ $stats['active_projects'] ?? '0' }}</h3>
                <p class="text-yellow-100 text-sm uppercase tracking-wide">Aktif Projeler</p>
            </div>
            <i class="fa-solid fa-code-branch absolute -right-2 top-2 text-7xl text-black opacity-10 group-hover:scale-110 transition-transform"></i>
        </div>

        <div class="bg-red-500 rounded shadow-sm relative overflow-hidden text-white group">
            <div class="p-4 relative z-10">
                <h3 class="text-4xl font-bold mb-1">{{ $stats['closest_exam_days'] ?? '0' }}</h3>
                <p class="text-red-100 text-xs uppercase tracking-wide mt-1">{{ $stats['closest_exam_name'] ?? 'Sınav' }}'A KALAN GÜN</p>
            </div>
            <i class="fa-solid fa-hourglass-half absolute -right-2 top-2 text-7xl text-black opacity-10 group-hover:scale-110 transition-transform"></i>
        </div>
    </div>
@endsection