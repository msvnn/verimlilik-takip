<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudyRecord;
use Illuminate\Support\Facades\Auth;

class StudyRecordController extends Controller
{
public function index()
    {
        $user = Auth::user();
        
        // 1. Sekme İçin: Çalışma Kayıtları
        $records = $user->studyRecords()->orderBy('study_date', 'desc')->get();
        
        // 2. Sekme İçin: Müfredat Ağacı (Dersler -> Konular -> Alt Konular)
        $subjects = $user->kpssSubjects()->with('topics.subtopics')->get();

        // 3. Sekme İçin: Rapor İstatistikleri
        $weeklyDuration = $user->studyRecords()->where('study_date', '>=', now()->subDays(7))->sum('duration');
        $monthlyDuration = $user->studyRecords()->where('study_date', '>=', now()->subDays(30))->sum('duration');
        $totalQuestions = $user->studyRecords()->sum('question_count');
        
        // Toplam Net Hesaplama
        $totalNet = $user->studyRecords()->get()->sum(function($record) {
            return max(0, $record->correct_count - ($record->wrong_count / 4));
        });

        return view('study-records', compact(
            'records', 'subjects', 'weeklyDuration', 'monthlyDuration', 'totalQuestions', 'totalNet'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'topic' => 'nullable|string|max:255',
            'type' => 'required|string',
            'duration' => 'nullable|integer|min:0',
            'question_count' => 'nullable|integer|min:0',
            'correct_count' => 'nullable|integer|min:0',
            'wrong_count' => 'nullable|integer|min:0',
            'study_date' => 'required|date',
        ]);

        // Veriyi kullanıcının ID'si ile ilişkilendirerek kaydediyoruz
        Auth::user()->studyRecords()->create($validated);

        return back()->with('success', 'Çalışma kaydı başarıyla eklendi!');
    }

    // --- MÜFREDAT YÖNETİMİ FONKSİYONLARI ---

    // 1. Yeni Ders Ekle (Örn: Tarih, Matematik)
    public function storeSubject(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        Auth::user()->kpssSubjects()->create(['name' => $request->name]);
        return back()->with('success', 'Yeni ders başarıyla eklendi!');
    }

    // 2. Derse Yeni Üst Konu Ekle (Örn: Osmanlı Devleti)
    public function storeTopic(Request $request, $subjectId)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $subject = Auth::user()->kpssSubjects()->findOrFail($subjectId);
        $subject->topics()->create(['name' => $request->name]);
        return back()->with('success', 'Konu başlığı eklendi!');
    }

    // 3. Üst Konuya Alt Başlık Ekle (Örn: Kuruluş Dönemi)
    public function storeSubtopic(Request $request, $topicId)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $topic = \App\Models\KpssTopic::findOrFail($topicId);
        $topic->subtopics()->create(['name' => $request->name]);
        return back()->with('success', 'Alt konu başarıyla eklendi!');
    }

    // 4. Alt Konuyu Tamamla / İptal Et (Checkbox Tıklaması)
    public function toggleSubtopic($subtopicId)
    {
        $subtopic = \App\Models\KpssSubtopic::findOrFail($subtopicId);
        $subtopic->update(['is_completed' => !$subtopic->is_completed]);
        
        // Bu işlem arka planda çok hızlı olacağı için mesaj göstermeye gerek yok
        return back();
    }
}