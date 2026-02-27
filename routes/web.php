<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController; // BİZİM EKLEDİĞİMİZ SATIR
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SettingController; // BİZİM EKLEDİĞİMİZ SATIR
use App\Http\Controllers\StudyRecordController; // BİZİM EKLEDİĞİMİZ SATIR

Route::get('/', function () {
    return view('welcome');
});

// BİZİM GÜNCELLEDİĞİMİZ DASHBOARD ROTASI
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/ayarlar', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/ayarlar', [SettingController::class, 'update'])->name('settings.update');
Route::get('/kpss-calismalari', [App\Http\Controllers\StudyRecordController::class, 'index'])->name('kpss.index');
    Route::post('/kpss-calismalari', [App\Http\Controllers\StudyRecordController::class, 'store'])->name('kpss.store');
    // KPSS Müfredat Rotaları
    Route::post('/mufredat/ders-ekle', [App\Http\Controllers\StudyRecordController::class, 'storeSubject'])->name('curriculum.subject.store');
    Route::post('/mufredat/konu-ekle/{subjectId}', [App\Http\Controllers\StudyRecordController::class, 'storeTopic'])->name('curriculum.topic.store');
    Route::post('/mufredat/alt-konu-ekle/{topicId}', [App\Http\Controllers\StudyRecordController::class, 'storeSubtopic'])->name('curriculum.subtopic.store');
    Route::post('/mufredat/tikla/{subtopicId}', [App\Http\Controllers\StudyRecordController::class, 'toggleSubtopic'])->name('curriculum.subtopic.toggle');
});

require __DIR__.'/auth.php';