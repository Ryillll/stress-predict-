<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('datasets', function (Blueprint $table) {
            $table->id();
            $table->integer('jam_tidur');
            $table->integer('jam_belajar');
            $table->integer('screen_time');
            $table->integer('tugas_mingguan');
            $table->tinyInteger('aktif_organisasi'); // 0-2
            $table->tinyInteger('stress_score');     // 1-5
            $table->tinyInteger('kualitas_tidur');   // 1-5
            $table->tinyInteger('kelelahan_fisik');  // 1-5
            $table->string('kategori');              // 🔥 label untuk KNN
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('datasets');
    }
};
