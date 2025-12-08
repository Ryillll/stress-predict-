<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dataset;

class DatasetController extends Controller
{
    // ===========================
    // 1. Halaman Index
    // ===========================
    public function index()
    {
        $datasets = Dataset::all();

        // Semua field
        $fields = [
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

        return view('dataset.index', compact('datasets', 'fields'));
    }


    // ===========================
    // 2. Halaman Form Create
    // ===========================
    public function create()
    {
        // Field untuk halaman create
        $fields_satu = ['jam_tidur', 'jam_belajar', 'screen_time', 'tugas_mingguan']; // 1-24
        $fields_dua  = ['aktif_organisasi', 'stress_score', 'kualitas_tidur', 'kelelahan_fisik', 'kategori']; // 1-5

        return view('dataset.create', compact('fields_satu', 'fields_dua'));
    }


    // ===========================
    // 3. Simpan Data Dataset
    // ===========================
    public function store(Request $request)
    {
        $request->validate([
            'jam_tidur' => 'required|integer|min:1|max:24',
            'jam_belajar' => 'required|integer|min:1|max:24',
            'screen_time' => 'required|integer|min:1|max:24',
            'tugas_mingguan' => 'required|integer|min:0|max:20',
            'aktif_organisasi' => 'required|integer|min:1|max:5',
            'stress_score' => 'required|integer|min:1|max:5',
            'kualitas_tidur' => 'required|integer|min:1|max:5',
            'kelelahan_fisik' => 'required|integer|min:1|max:5',
            'kategori' => 'required|string|in:ringan,sedang,berat',
        ]);

        Dataset::create($request->all());

        return redirect()->route('dataset.index')->with('success', 'Data berhasil ditambahkan!');
    }

    // ===========================
    // 4. Prediksi KNN
    // ===========================
    public function predict(Request $request)
    {
        // Validation input prediksi
        $request->validate([
            'jam_tidur'         => 'required|integer|min:1|max:24',
            'jam_belajar'       => 'required|integer|min:1|max:24',
            'screen_time'       => 'required|integer|min:1|max:24',
            'tugas_mingguan'    => 'required|integer|min:1|max:24',
            'aktif_organisasi'  => 'required|integer|min:1|max:5',
            'stress_score'      => 'required|integer|min:1|max:5',
            'kualitas_tidur'    => 'required|integer|min:1|max:5',
            'kelelahan_fisik'   => 'required|integer|min:1|max:5',
            'k'                 => 'required|integer|min:1',
        ]);

        // Field yang dipakai KNN
        $fields = [
            'jam_tidur',
            'jam_belajar',
            'screen_time',
            'tugas_mingguan',
            'aktif_organisasi',
            'stress_score',
            'kualitas_tidur',
            'kelelahan_fisik'
        ];

        $trainingData = Dataset::all();

        // ----------------------------
        // 1. Hitung MIN-MAX
        // ----------------------------
        $minMax = [];
        foreach ($fields as $field) {
            $minMax[$field] = [
                'min' => $trainingData->min($field),
                'max' => $trainingData->max($field)
            ];
        }

        // ----------------------------
        // 2. Normalisasi input user
        // ----------------------------
        $input = [];
        foreach ($fields as $field) {
            $input[] = ($request->$field - $minMax[$field]['min']) /
                (($minMax[$field]['max'] - $minMax[$field]['min']) ?: 1);
        }

        $distances = [];

        // ----------------------------
        // 3. Hitung jarak ke data training
        // ----------------------------
        foreach ($trainingData as $data) {

            $trainRow = [];
            foreach ($fields as $field) {
                $trainRow[] = ($data->$field - $minMax[$field]['min']) /
                    (($minMax[$field]['max'] - $minMax[$field]['min']) ?: 1);
            }

            $dist = $this->euclideanDistance($input, $trainRow);

            $distances[] = [
                'kategori' => $data->kategori,
                'distance' => $dist
            ];
        }

        // Urutkan kecil → besar
        usort($distances, fn($a, $b) => $a['distance'] <=> $b['distance']);

        // Ambil K
        $k = min((int)$request->k, count($distances));

        // Ambil tetangga terdekat
        $nearest = array_slice($distances, 0, $k);

        // ----------------------------
        // 4. Voting kategori
        // ----------------------------
        $votes = [];
        foreach ($nearest as $n) {
            $votes[$n['kategori']] = ($votes[$n['kategori']] ?? 0) + 1;
        }

        $prediction = array_search(max($votes), $votes);

        // ----------------------------
        // 5. Return hasil
        // ----------------------------
        return view('dataset.index', [
            'datasets'   => $trainingData,
            'fields'     => array_merge($fields, ['kategori']),
            'prediction' => $prediction,
            'nearest'    => $nearest,
        ]);
    }


    // ===========================
    // FUNCTION: Hitung Jarak
    // ===========================
    private function euclideanDistance($data1, $data2)
    {
        $sum = 0;
        foreach ($data1 as $key => $value) {
            $sum += pow($value - $data2[$key], 2);
        }
        return sqrt($sum);
    }
}
