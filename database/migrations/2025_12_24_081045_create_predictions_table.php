<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('jam_tidur');
            $table->integer('jam_belajar');
            $table->integer('screen_time');
            $table->integer('tugas_mingguan');
            $table->integer('aktif_organisasi');
            $table->integer('stress_score');
            $table->integer('kualitas_tidur');
            $table->integer('kelelahan_fisik');
            $table->string('hasil_prediksi');
            $table->json('nearest_data')->nullable();
            $table->integer('k_value');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('predictions');
    }
};
