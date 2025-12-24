<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prediction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'jam_tidur',
        'jam_belajar',
        'screen_time',
        'tugas_mingguan',
        'aktif_organisasi',
        'stress_score',
        'kualitas_tidur',
        'kelelahan_fisik',
        'hasil_prediksi',
        'nearest_data',
        'k_value'
    ];

    protected $casts = [
        'nearest_data' => 'array'
    ];
}
