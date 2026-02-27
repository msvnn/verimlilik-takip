<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\Exam;          // Sınav modelimizi dahil ettik
use App\Models\StudyRecord;   // Çalışma günlüğü modelimizi dahil ettik

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // 1. En Yakın Sınavı Dinamik Olarak Bulma
        // exam_date'i bugünden büyük veya eşit olanları tarihe göre sıralayıp ilkini alıyoruz.
        $closestExam = Exam::where('exam_date', '>=', now())
                           ->orderBy('exam_date', 'asc')
                           ->first();
        
        $daysLeft = 0;
        $examName = 'SINAV';

        // Eğer veritabanında ileri tarihli bir sınav varsa hesaplama yap
        if ($closestExam) {
            $daysLeft = round(Carbon::now()->diffInDays(Carbon::parse($closestExam->exam_date), false));
            $examName = mb_strtoupper($closestExam->name); // Görünüm uyumu için büyük harfe çeviriyoruz
        }

        // 2. Bugün Çözülen Soruları Dinamik Çekme
        // StudyRecord tablosundan study_date sütunu "bugün" olanların question_count toplamını alıyoruz
        $todayQuestions = StudyRecord::whereDate('study_date', Carbon::today())
                                     ->sum('question_count');

        // 3. Arayüze (Blade'e) Gönderilecek İstatistikler
        $stats = [
            'closest_exam_days'  => $daysLeft,       // Eskiden 'kpss_days_left' idi, artık dinamik
            'closest_exam_name'  => $examName,       // Hangi sınava kaldığını göstermek için eklendi
            'today_questions'    => $todayQuestions, // Veritabanından gelen gerçek sayı
            'today_typing_speed' => 0,               // Klavye modülü yapılınca buraya bağlanacak
            'active_projects'    => 0                // Proje modülü yapılınca buraya bağlanacak
        ];

        return view('dashboard', compact('stats'));
    }
}