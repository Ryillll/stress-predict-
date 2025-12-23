<?php

namespace App\Imports;

use App\Models\Dataset;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Facades\Auth;

class DatasetImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        return new Dataset([
            'user_id' => Auth::id(), // ✅ Tambahkan user_id otomatis
            'jam_tidur' => $row['jam_tidur'],
            'jam_belajar' => $row['jam_belajar'],
            'screen_time' => $row['screen_time'],
            'tugas_mingguan' => $row['tugas_mingguan'],
            'aktif_organisasi' => $row['aktif_organisasi'],
            'stress_score' => $row['stress_score'],
            'kualitas_tidur' => $row['kualitas_tidur'],
            'kelelahan_fisik' => $row['kelelahan_fisik'],
            'kategori' => $row['kategori'],
        ]);
    }

    public function rules(): array
    {
        return [
            '*.jam_tidur' => 'required|integer|min:1|max:24',
            '*.jam_belajar' => 'required|integer|min:1|max:24',
            '*.screen_time' => 'required|integer|min:1|max:24',
            '*.tugas_mingguan' => 'required|integer|min:0|max:20',
            '*.aktif_organisasi' => 'required|integer|min:1|max:5',
            '*.stress_score' => 'required|integer|min:1|max:5',
            '*.kualitas_tidur' => 'required|integer|min:1|max:5',
            '*.kelelahan_fisik' => 'required|integer|min:1|max:5',
            '*.kategori' => 'required|in:ringan,sedang,berat',
        ];
    }
}
