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
    Schema::create('kpss_topics', function (Blueprint $table) {
        $table->id();
        $table->foreignId('kpss_subject_id')->constrained()->onDelete('cascade'); // Hangi derse ait?
        $table->string('name'); // Üst Konu Adı
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kpss_topics');
    }
};
