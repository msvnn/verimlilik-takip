<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('study_records', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Hangi kullanıcıya ait?
        $table->string('subject'); // Matematik, Tarih, Türkçe vb.
        $table->string('topic')->nullable(); // Üslü Sayılar, Osmanlı Yükselme vb.
        $table->string('type'); // Konu Çalışması, Soru Çözümü, Deneme
        $table->integer('duration')->nullable(); // Kaç dakika çalıştı?
        $table->integer('question_count')->default(0); // Toplam soru
        $table->integer('correct_count')->default(0); // Doğru
        $table->integer('wrong_count')->default(0); // Yanlış
        $table->date('study_date'); // Ne zaman çalıştı?
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('study_records');
    }
};
