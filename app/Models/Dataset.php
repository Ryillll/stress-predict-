<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dataset extends Model
{
    protected $table = 'datasets'; // sesuaikan migration
    protected $fillable = [
        'jam_tidur',
        'jam_belajar',
        'screen_time',
        'tugas_mingguan',
        'aktif_organisasi',
        'stress_score',
        'kualitas_tidur',
        'kelelahan_fisik',
        'kategori'
    ];
}
