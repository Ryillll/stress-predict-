<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dataset extends Model
{
    protected $table = 'datasets';

    protected $fillable = [
        'user_id', // ← TAMBAHKAN INI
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

    // Relasi ke User (opsional tapi disarankan)
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
