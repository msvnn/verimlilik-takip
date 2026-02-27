@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-normal text-gray-800">{{ $global_settings['sinav_adi'] ?? 'Sınav' }} Koçluk Paneli</h1>
    
    <div class="bg-blue-100 text-blue-800 text-sm font-medium px-4 py-2 rounded border border-blue-200 shadow-sm flex items-center gap-2">
        <i class="fa-solid fa-flag-checkered"></i> 
        Hedef: 
        @if(!empty($global_settings['sinav_tarihi']))
            <span class="font-bold">{{ \Carbon\Carbon::parse($global_settings['sinav_tarihi'])->format('d.m.Y') }}</span>
            @php
                $kalanGun = round(\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($global_settings['sinav_tarihi']), false));
            @endphp
            @if($kalanGun > 0)
                <span class="bg-blue-600 text-white px-2 py-0.5 rounded-full text-xs ml-1">{{ $kalanGun }} Gün Kaldı</span>
            @elseif($kalanGun == 0)
                <span class="bg-red-500 text-white px-2 py-0.5 rounded-full text-xs ml-1">Sınav Günü!</span>
            @else
                <span class="bg-gray-500 text-white px-2 py-0.5 rounded-full text-xs ml-1">Sınav Geçti</span>
            @endif
        @else
            Tarih Belirlenmedi
        @endif
    </div>
</div>

<div x-data="{ 
        tab: localStorage.getItem('studyPanelTab') || 'gunluk',
        init() {
            this.$watch('tab', value => localStorage.setItem('studyPanelTab', value))
        }
    }" class="w-full">
        
        <div class="flex border-b border-gray-300 mb-6 gap-2">
            <button @click="tab = 'gunluk'" :class="{ 'bg-blue-600 text-white shadow-md': tab === 'gunluk', 'bg-white text-gray-600 hover:bg-gray-50': tab !== 'gunluk' }" class="px-6 py-3 font-semibold rounded-t-lg transition-all flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square"></i> Çalışma Günlüğü
            </button>
            <button @click="tab = 'mufredat'" :class="{ 'bg-blue-600 text-white shadow-md': tab === 'mufredat', 'bg-white text-gray-600 hover:bg-gray-50': tab !== 'mufredat' }" class="px-6 py-3 font-semibold rounded-t-lg transition-all flex items-center gap-2">
                <i class="fa-solid fa-sitemap"></i> Müfredat Takibi
            </button>
            <button @click="tab = 'raporlar'" :class="{ 'bg-blue-600 text-white shadow-md': tab === 'raporlar', 'bg-white text-gray-600 hover:bg-gray-50': tab !== 'raporlar' }" class="px-6 py-3 font-semibold rounded-t-lg transition-all flex items-center gap-2">
                <i class="fa-solid fa-chart-line"></i> Performans Raporu
            </button>
        </div>

        <div x-show="tab === 'gunluk'" x-transition.opacity.duration.300ms class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1">
                <div class="bg-white shadow-sm rounded border-t-[3px] border-blue-500">
                    <div class="border-b border-gray-100 px-4 py-3">
                        <h3 class="text-gray-700 text-lg font-normal"><i class="fa-solid fa-plus-circle text-blue-500 mr-2"></i>Yeni Çalışma Ekle</h3>
                    </div>
                    <form action="{{ route('kpss.store') }}" method="POST" class="p-5 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tarih</label>
                            <input type="date" name="study_date" value="{{ date('Y-m-d') }}" required class="w-full border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ders</label>
                            <select name="subject" required class="w-full border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors">
                                <option value="">Seçiniz...</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->name }}">{{ $subject->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Konu <span class="text-gray-400 text-xs">(İsteğe Bağlı)</span></label>
                            <input type="text" name="topic" placeholder="Örn: Osmanlı Yükselme" class="w-full border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Çalışma Türü</label>
                            <select name="type" required class="w-full border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500">
                                <option value="Soru Çözümü">Soru Çözümü</option>
                                <option value="Konu Anlatımı">Konu Anlatımı</option>
                                <option value="Deneme Sınavı">Deneme Sınavı</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-4 border-t pt-4 mt-2">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Süre (Dk)</label>
                                <input type="number" name="duration" min="0" placeholder="0" class="w-full border-gray-300 rounded focus:border-blue-500 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-blue-600 uppercase mb-1">Top. Soru</label>
                                <input type="number" name="question_count" min="0" placeholder="0" class="w-full border-blue-300 rounded focus:border-blue-500 focus:ring-blue-500 bg-blue-50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-green-600 uppercase mb-1">Doğru</label>
                                <input type="number" name="correct_count" min="0" placeholder="0" class="w-full border-green-300 rounded focus:border-green-500 focus:ring-green-500 bg-green-50">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-red-600 uppercase mb-1">Yanlış</label>
                                <input type="number" name="wrong_count" min="0" placeholder="0" class="w-full border-red-300 rounded focus:border-red-500 focus:ring-red-500 bg-red-50">
                            </div>
                        </div>
                        <div class="pt-4">
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-4 rounded shadow flex items-center justify-center gap-2">
                                <i class="fa-solid fa-save"></i> Veriyi Kaydet
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white shadow-sm rounded border-t-[3px] border-green-500 h-full flex flex-col">
                    <div class="border-b border-gray-100 px-4 py-3 flex justify-between items-center bg-gray-50">
                        <h3 class="text-gray-700 text-lg font-normal"><i class="fa-solid fa-list text-green-500 mr-2"></i>Son Çalışmalarım</h3>
                    </div>
                    <div class="p-0 overflow-x-auto flex-1">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-100 border-b">
                                <tr>
                                    <th class="px-5 py-4">Tarih</th>
                                    <th class="px-5 py-4">Ders & Konu</th>
                                    <th class="px-5 py-4 text-center">Tür</th>
                                    <th class="px-5 py-4 text-center">Net</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($records ?? [] as $record)
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="px-5 py-3 font-medium text-gray-900 whitespace-nowrap">{{ \Carbon\Carbon::parse($record->study_date)->format('d.m.Y') }}</td>
                                        <td class="px-5 py-3">
                                            <div class="font-bold text-blue-600">{{ $record->subject }}</div>
                                            <div class="text-xs text-gray-400">{{ $record->topic ?? '-' }}</div>
                                        </td>
                                        <td class="px-5 py-3 text-center"><span class="bg-gray-100 text-gray-700 text-xs px-2.5 py-1 rounded border">{{ $record->type }}</span></td>
                                        <td class="px-5 py-3 text-center">
                                            @if($record->question_count > 0)
                                                @php $net = $record->correct_count - ($record->wrong_count / 4); @endphp
                                                <span class="font-bold px-2 py-1 rounded {{ $net > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $net }}</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center py-8 text-gray-400">Henüz kayıt yok.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

<div x-show="tab === 'mufredat'" style="display: none;" x-transition.opacity.duration.300ms>
    <div class="bg-white rounded shadow-sm border-t-[3px] border-indigo-500 p-6" x-data="{ showSubjectForm: false, activeTopicForm: null, activeSubtopicForm: null }">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Ders ve Konu Ağacı</h2>
                <p class="text-sm text-gray-500">Müfredatını oluştur, tamamladıkça işaretle ve ilerlemeni gör.</p>
            </div>
            <button @click="showSubjectForm = !showSubjectForm" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded shadow text-sm font-medium flex items-center gap-2 transition-colors">
                <i class="fa-solid" :class="showSubjectForm ? 'fa-minus' : 'fa-plus'"></i> Yeni Ders Ekle
            </button>
        </div>

        <div x-show="showSubjectForm" x-transition class="mb-6 bg-indigo-50 p-4 rounded-lg border border-indigo-100">
            <form action="{{ route('curriculum.subject.store') }}" method="POST" class="flex gap-3">
                @csrf
                <input type="text" name="name" required placeholder="Ders Adı (Örn: Matematik)" class="flex-1 border-gray-300 rounded focus:border-indigo-500 focus:ring-indigo-500">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded font-bold transition-colors">Ekle</button>
            </form>
        </div>

        <div class="space-y-6">
            @forelse($subjects as $subject)
                @php
                    $totalSubtopics = 0;
                    $completedSubtopics = 0;
                    foreach($subject->topics as $topic) {
                        $totalSubtopics += $topic->subtopics->count();
                        $completedSubtopics += $topic->subtopics->where('is_completed', true)->count();
                    }
                    $progress = $totalSubtopics > 0 ? round(($completedSubtopics / $totalSubtopics) * 100) : 0;
                @endphp

                <div class="border border-gray-200 rounded-lg overflow-hidden shadow-sm">
                    <div class="bg-gray-50 px-4 py-3 flex flex-wrap justify-between items-center border-b border-gray-200 gap-4">
                        <div class="flex items-center gap-4">
                            <h3 class="font-bold text-lg text-indigo-800"><i class="fa-solid fa-book-open mr-2 text-indigo-500"></i>{{ $subject->name }}</h3>
                            
                            <div class="w-32 h-2.5 bg-gray-200 rounded-full overflow-hidden flex items-center">
                                <div class="h-full {{ $progress == 100 ? 'bg-green-500' : 'bg-indigo-500' }} transition-all duration-500" style="width: {{ $progress }}%"></div>
                            </div>
                            <span class="text-xs font-bold {{ $progress == 100 ? 'text-green-600' : 'text-indigo-600' }}">%{{ $progress }}</span>
                        </div>
                        
                        <button @click="activeTopicForm = activeTopicForm === {{ $subject->id }} ? null : {{ $subject->id }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium bg-white px-3 py-1 rounded border border-indigo-200 hover:bg-indigo-50 transition-colors">
                            <i class="fa-solid fa-folder-plus mr-1"></i> Üst Konu Ekle
                        </button>
                    </div>

                    <div class="p-4 bg-white">
                        <div x-show="activeTopicForm === {{ $subject->id }}" x-transition class="mb-4">
                            <form action="{{ route('curriculum.topic.store', $subject->id) }}" method="POST" class="flex gap-2">
                                @csrf
                                <input type="text" name="name" required placeholder="Yeni Üst Konu (Örn: Osmanlı Devleti)" class="flex-1 text-sm border-gray-300 rounded focus:border-indigo-500 py-1.5">
                                <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-1.5 rounded text-sm font-bold">Kaydet</button>
                            </form>
                        </div>

                        @forelse($subject->topics as $topic)
                            <div class="mb-5 last:mb-0">
                                <h4 class="font-semibold text-gray-700 mb-2 border-b border-gray-100 pb-2 flex justify-between items-center">
                                    <span class="flex items-center gap-2"><i class="fa-solid fa-caret-right text-gray-400"></i> {{ $topic->name }}</span>
                                    <button @click="activeSubtopicForm = activeSubtopicForm === {{ $topic->id }} ? null : {{ $topic->id }}" class="text-xs text-blue-500 hover:text-blue-700 bg-blue-50 px-2 py-1 rounded">
                                        <i class="fa-solid fa-plus mr-1"></i> Alt Konu
                                    </button>
                                </h4>

                                <div x-show="activeSubtopicForm === {{ $topic->id }}" x-transition class="mb-3 ml-6">
                                    <form action="{{ route('curriculum.subtopic.store', $topic->id) }}" method="POST" class="flex gap-2">
                                        @csrf
                                        <input type="text" name="name" required placeholder="Alt Konu (Örn: Kuruluş Dönemi)" class="flex-1 text-sm border-gray-300 rounded focus:border-blue-500 py-1">
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm font-bold">Ekle</button>
                                    </form>
                                </div>

                                <ul class="space-y-1 ml-6">
                                    @forelse($topic->subtopics as $subtopic)
                                        <li>
                                            <form action="{{ route('curriculum.subtopic.toggle', $subtopic->id) }}" method="POST" class="m-0">
                                                @csrf
                                                <button type="submit" class="flex items-center gap-3 w-full text-left p-1.5 hover:bg-gray-50 rounded transition-colors group">
                                                    <div class="w-5 h-5 rounded border flex items-center justify-center {{ $subtopic->is_completed ? 'bg-green-500 border-green-500' : 'bg-white border-gray-300 group-hover:border-green-400' }} transition-colors">
                                                        @if($subtopic->is_completed)
                                                            <i class="fa-solid fa-check text-white text-xs"></i>
                                                        @endif
                                                    </div>
                                                    <span class="text-sm {{ $subtopic->is_completed ? 'text-gray-400 line-through' : 'text-gray-700 font-medium' }}">
                                                        {{ $subtopic->name }}
                                                    </span>
                                                </button>
                                            </form>
                                        </li>
                                    @empty
                                        <li class="text-xs text-gray-400 italic py-1"><i class="fa-solid fa-circle-info mr-1"></i>Henüz alt konu eklenmedi.</li>
                                    @endforelse
                                </ul>
                            </div>
                        @empty
                            <div class="text-sm text-gray-400 italic bg-gray-50 p-3 rounded border border-dashed border-gray-200">
                                Bu derse henüz konu başlığı eklemediniz. Sağ üstten "Üst Konu Ekle" butonunu kullanabilirsiniz.
                            </div>
                        @endforelse
                    </div>
                </div>
            @empty
                <div class="text-center py-12 bg-white rounded shadow-sm border border-gray-200">
                    <div class="w-20 h-20 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-sitemap text-4xl text-indigo-300"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-700">Müfredatınız Boş</h3>
                    <p class="text-gray-500 mt-1 mb-4">Takip etmek istediğiniz dersleri ekleyerek hemen başlayın.</p>
                    <button @click="showSubjectForm = true" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-full shadow font-bold transition-colors">
                        İlk Dersimi Ekle
                    </button>
                </div>
            @endforelse
        </div>
    </div>
</div>

        <div x-show="tab === 'raporlar'" style="display: none;" x-transition.opacity.duration.300ms>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-blue-500">
                    <div class="text-sm text-gray-500 uppercase font-bold mb-1">Bu Hafta Çalışılan</div>
                    <div class="text-3xl font-black text-gray-800">{{ $weeklyDuration }} <span class="text-sm font-medium text-gray-500">Dk</span></div>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-purple-500">
                    <div class="text-sm text-gray-500 uppercase font-bold mb-1">Bu Ay Çalışılan</div>
                    <div class="text-3xl font-black text-gray-800">{{ $monthlyDuration }} <span class="text-sm font-medium text-gray-500">Dk</span></div>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-orange-500">
                    <div class="text-sm text-gray-500 uppercase font-bold mb-1">Çözülen Soru</div>
                    <div class="text-3xl font-black text-gray-800">{{ $totalQuestions }} <span class="text-sm font-medium text-gray-500">Adet</span></div>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-green-500">
                    <div class="text-sm text-gray-500 uppercase font-bold mb-1">Kümülatif Net</div>
                    <div class="text-3xl font-black text-green-600">{{ $totalNet }} <span class="text-sm font-medium text-gray-500">Net</span></div>
                </div>
            </div>

            <div class="bg-white rounded shadow-sm p-6 border border-gray-100 flex flex-col items-center justify-center min-h-[300px]">
                <i class="fa-solid fa-chart-pie text-6xl text-gray-200 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-500">Detaylı Grafikler Hazırlanıyor...</h3>
                <p class="text-sm text-gray-400 mt-2">Daha fazla veri girdikçe burada haftalık net artış grafiklerin belirecek.</p>
            </div>
        </div>

    </div>
@endsection