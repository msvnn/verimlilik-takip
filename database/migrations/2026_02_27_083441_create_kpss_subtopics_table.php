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
    Schema::create('kpss_subtopics', function (Blueprint $table) {
        $table->id();
        $table->foreignId('kpss_topic_id')->constrained()->onDelete('cascade'); // Hangi üst konuya ait?
        $table->string('name'); // Alt Konu Adı
        $table->boolean('is_completed')->default(false); // Tik atıldı mı? (Tamamlandı mı?)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kpss_subtopics');
    }
};
