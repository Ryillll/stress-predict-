<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dataset;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DatasetImport;
use Illuminate\Support\Facades\Auth;

class DatasetController extends Controller
{
    public function index()
    {
        // Hanya tampilkan data milik user yang login
        $datasets = Auth::user()->datasets;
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

    public function create()
    {
        $fields_satu = ['jam_tidur', 'jam_belajar', 'screen_time', 'tugas_mingguan'];
        $fields_dua  = ['aktif_organisasi', 'stress_score', 'kualitas_tidur', 'kelelahan_fisik', 'kategori'];
        return view('dataset.create', compact('fields_satu', 'fields_dua'));
    }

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
            'kategori' => 'required|in:ringan,sedang,berat',
        ]);

        // ✅ TAMBAHKAN user_id
        $data = $request->all();
        $data['user_id'] = Auth::id();

        Dataset::create($data);
        return redirect()->route('dataset.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function predict(Request $request)
    {
        $request->validate([
            'jam_tidur' => 'required|integer|min:1|max:24',
            'jam_belajar' => 'required|integer|min:1|max:24',
            'screen_time' => 'required|integer|min:1|max:24',
            'tugas_mingguan' => 'required|integer|min:1|max:24',
            'aktif_organisasi' => 'required|integer|min:1|max:5',
            'stress_score' => 'required|integer|min:1|max:5',
            'kualitas_tidur' => 'required|integer|min:1|max:5',
            'kelelahan_fisik' => 'required|integer|min:1|max:5',
            'k' => 'required|integer|min:1',
        ]);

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

        // ✅ Ambil data training milik user yang login
        $trainingData = Auth::user()->datasets;

        if ($trainingData->isEmpty()) {
            return back()->withErrors(['Tidak ada data training. Silakan tambah data terlebih dahulu.']);
        }

        $minMax = [];
        foreach ($fields as $field) {
            $minMax[$field] = [
                'min' => $trainingData->min($field) ?: 0,
                'max' => $trainingData->max($field) ?: 1,
            ];
        }

        $input = [];
        foreach ($fields as $field) {
            $input[] = ($request->$field - $minMax[$field]['min']) /
                max(1, $minMax[$field]['max'] - $minMax[$field]['min']);
        }

        $distances = [];
        foreach ($trainingData as $data) {
            $trainRow = [];
            foreach ($fields as $field) {
                $trainRow[] = ($data->$field - $minMax[$field]['min']) /
                    max(1, $minMax[$field]['max'] - $minMax[$field]['min']);
            }
            $dist = $this->euclideanDistance($input, $trainRow);
            $distances[] = ['kategori' => $data->kategori, 'distance' => $dist];
        }

        usort($distances, fn($a, $b) => $a['distance'] <=> $b['distance']);
        $k = min((int) $request->k, count($distances));
        $nearest = array_slice($distances, 0, $k);

        $votes = [];
        foreach ($nearest as $n) {
            $votes[$n['kategori']] = ($votes[$n['kategori']] ?? 0) + 1;
        }
        $prediction = array_search(max($votes), $votes);

        return view('dataset.index', [
            'datasets' => $trainingData,
            'fields' => array_merge($fields, ['kategori']),
            'prediction' => $prediction,
            'nearest' => $nearest,
        ]);
    }

    public function showImport()
    {
        return view('dataset.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048'
        ]);

        try {
            Excel::import(new DatasetImport, $request->file('file'));
            return redirect()->route('dataset.index')
                ->with('success', 'Dataset berhasil diimpor!');
        } catch (\Exception $e) {
            return back()->withErrors(['file' => 'Gagal mengimpor file: ' . $e->getMessage()]);
        }
    }

    private function euclideanDistance($data1, $data2)
    {
        $sum = 0;
        foreach ($data1 as $key => $value) {
            $sum += pow($value - $data2[$key], 2);
        }
        return sqrt($sum);
    }
}
