<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Dataset;
use App\Models\Prediction; // ← Tambahkan ini
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 *
 * @method \Illuminate\Database\Eloquent\Collection|Dataset[] datasets()
 * @method \Illuminate\Database\Eloquent\Builder datasets()
 * @method \Illuminate\Database\Eloquent\Collection|Prediction[] predictions()
 * @method \Illuminate\Database\Eloquent\Builder predictions()
 * 
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // 🔗 Relasi ke Dataset (hasil asesmen harian)
    public function datasets()
    {
        return $this->hasMany(Dataset::class);
    }

    // 🔗 Relasi ke Prediction (hasil prediksi KNN)
    public function predictions()
    {
        return $this->hasMany(Prediction::class);
    }
    
    // 📅 Ambil asesmen hari ini
    public function assessmentHariIni()
    {
        return $this->datasets()->whereDate('created_at', Carbon::today())->first();
    }

    // 😌 Status stres berdasarkan skor terakhir (1-5)
    public function statusStres()
    {
        $latest = $this->datasets()->latest()->first();
        if (!$latest) return 'Belum ada data';

        $score = $latest->stress_score;
        if ($score >= 4) return 'Berat';
        if ($score == 3) return 'Sedang';
        return 'Ringan';
    }

    // 😴 Status kelelahan berdasarkan skor terakhir (1-5)
    public function statusKelelahan()
    {
        $latest = $this->datasets()->latest()->first();
        if (!$latest) return 'Belum ada data';

        $score = $latest->kelelahan_fisik;
        if ($score >= 4) return 'Berat';
        if ($score == 3) return 'Sedang';
        return 'Ringan';
    }

    // 📊 Grafik stres 7 hari terakhir
    public function getStresByDay()
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $avg = $this->datasets()
                ->whereDate('created_at', $date)
                ->avg('stress_score');
            $data[] = round($avg ?? 0, 1);
        }
        return $data;
    }
}
