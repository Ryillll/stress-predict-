<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dataset;

class DatasetSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['jam_tidur' => 8, 'jam_belajar' => 3, 'screen_time' => 4, 'tugas_mingguan' => 5, 'aktif_organisasi' => 0, 'stress_score' => 1, 'kualitas_tidur' => 4, 'kelelahan_fisik' => 1, 'kategori' => 'ringan'],
            ['jam_tidur' => 7, 'jam_belajar' => 4, 'screen_time' => 5, 'tugas_mingguan' => 7, 'aktif_organisasi' => 1, 'stress_score' => 2, 'kualitas_tidur' => 4, 'kelelahan_fisik' => 2, 'kategori' => 'ringan'],
            ['jam_tidur' => 6, 'jam_belajar' => 5, 'screen_time' => 6, 'tugas_mingguan' => 10, 'aktif_organisasi' => 1, 'stress_score' => 3, 'kualitas_tidur' => 3, 'kelelahan_fisik' => 3, 'kategori' => 'sedang'],
            ['jam_tidur' => 5, 'jam_belajar' => 6, 'screen_time' => 7, 'tugas_mingguan' => 12, 'aktif_organisasi' => 2, 'stress_score' => 3, 'kualitas_tidur' => 3, 'kelelahan_fisik' => 3, 'kategori' => 'sedang'],
            ['jam_tidur' => 4, 'jam_belajar' => 8, 'screen_time' => 9, 'tugas_mingguan' => 15, 'aktif_organisasi' => 2, 'stress_score' => 4, 'kualitas_tidur' => 2, 'kelelahan_fisik' => 4, 'kategori' => 'berat'],
            ['jam_tidur' => 3, 'jam_belajar' => 9, 'screen_time' => 10, 'tugas_mingguan' => 17, 'aktif_organisasi' => 2, 'stress_score' => 5, 'kualitas_tidur' => 1, 'kelelahan_fisik' => 5, 'kategori' => 'berat'],
            ['jam_tidur' => 7, 'jam_belajar' => 2, 'screen_time' => 5, 'tugas_mingguan' => 4, 'aktif_organisasi' => 0, 'stress_score' => 1, 'kualitas_tidur' => 4, 'kelelahan_fisik' => 2, 'kategori' => 'ringan'],
            ['jam_tidur' => 6, 'jam_belajar' => 3, 'screen_time' => 7, 'tugas_mingguan' => 9, 'aktif_organisasi' => 1, 'stress_score' => 2, 'kualitas_tidur' => 3, 'kelelahan_fisik' => 3, 'kategori' => 'sedang'],
            ['jam_tidur' => 5, 'jam_belajar' => 6, 'screen_time' => 8, 'tugas_mingguan' => 13, 'aktif_organisasi' => 2, 'stress_score' => 4, 'kualitas_tidur' => 2, 'kelelahan_fisik' => 4, 'kategori' => 'berat'],
            ['jam_tidur' => 8, 'jam_belajar' => 4, 'screen_time' => 3, 'tugas_mingguan' => 6, 'aktif_organisasi' => 1, 'stress_score' => 1, 'kualitas_tidur' => 5, 'kelelahan_fisik' => 1, 'kategori' => 'ringan'],
            ['jam_tidur' => 6, 'jam_belajar' => 7, 'screen_time' => 7, 'tugas_mingguan' => 11, 'aktif_organisasi' => 2, 'stress_score' => 3, 'kualitas_tidur' => 3, 'kelelahan_fisik' => 3, 'kategori' => 'sedang'],
            ['jam_tidur' => 4, 'jam_belajar' => 9, 'screen_time' => 10, 'tugas_mingguan' => 18, 'aktif_organisasi' => 2, 'stress_score' => 5, 'kualitas_tidur' => 1, 'kelelahan_fisik' => 5, 'kategori' => 'berat'],
            ['jam_tidur' => 7, 'jam_belajar' => 5, 'screen_time' => 6, 'tugas_mingguan' => 8, 'aktif_organisasi' => 1, 'stress_score' => 2, 'kualitas_tidur' => 4, 'kelelahan_fisik' => 2, 'kategori' => 'ringan'],
            ['jam_tidur' => 5, 'jam_belajar' => 6, 'screen_time' => 8, 'tugas_mingguan' => 14, 'aktif_organisasi' => 2, 'stress_score' => 4, 'kualitas_tidur' => 2, 'kelelahan_fisik' => 4, 'kategori' => 'berat'],
            ['jam_tidur' => 6, 'jam_belajar' => 4, 'screen_time' => 7, 'tugas_mingguan' => 10, 'aktif_organisasi' => 1, 'stress_score' => 3, 'kualitas_tidur' => 3, 'kelelahan_fisik' => 3, 'kategori' => 'sedang'],
            ['jam_tidur' => 3, 'jam_belajar' => 8, 'screen_time' => 9, 'tugas_mingguan' => 16, 'aktif_organisasi' => 2, 'stress_score' => 5, 'kualitas_tidur' => 1, 'kelelahan_fisik' => 5, 'kategori' => 'berat'],
            ['jam_tidur' => 8, 'jam_belajar' => 3, 'screen_time' => 4, 'tugas_mingguan' => 5, 'aktif_organisasi' => 0, 'stress_score' => 1, 'kualitas_tidur' => 4, 'kelelahan_fisik' => 1, 'kategori' => 'ringan'],
            ['jam_tidur' => 6, 'jam_belajar' => 5, 'screen_time' => 6, 'tugas_mingguan' => 9, 'aktif_organisasi' => 1, 'stress_score' => 3, 'kualitas_tidur' => 3, 'kelelahan_fisik' => 3, 'kategori' => 'sedang'],
            ['jam_tidur' => 4, 'jam_belajar' => 7, 'screen_time' => 9, 'tugas_mingguan' => 14, 'aktif_organisasi' => 2, 'stress_score' => 4, 'kualitas_tidur' => 2, 'kelelahan_fisik' => 5, 'kategori' => 'berat']
        ];

        foreach ($data as $item) {
            Dataset::create($item);
        }
    }
}
