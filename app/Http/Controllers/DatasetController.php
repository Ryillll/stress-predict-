<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dataset;
use App\Models\Prediction;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DatasetImport;
use Illuminate\Support\Facades\Auth; // ✅ IMPORT INI WAJIB ADA
use Illuminate\Support\Facades\Session;
use App\Models\User;

class DatasetController extends Controller
{
    public function index()
    {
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

        $data = $request->all();
        $data['user_id'] = Auth::id(); // ✅ Sekarang berjalan normal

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

        /** @var User $user */
        $user = Auth::user();
        $trainingData = $user->datasets()
            ->whereNotIn('kategori', ['prediksi'])
            ->get();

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

        Prediction::create([
            'user_id' => Auth::id(),
            'jam_tidur' => $request->jam_tidur,
            'jam_belajar' => $request->jam_belajar,
            'screen_time' => $request->screen_time,
            'tugas_mingguan' => $request->tugas_mingguan,
            'aktif_organisasi' => $request->aktif_organisasi,
            'stress_score' => $request->stress_score,
            'kualitas_tidur' => $request->kualitas_tidur,
            'kelelahan_fisik' => $request->kelelahan_fisik,
            'hasil_prediksi' => $prediction,
            'nearest_data' => $nearest,
            'k_value' => $request->k
        ]);

        // ✅ SIMPAN HASIL KE SESSION
        Session::flash('prediction_result', [
            'prediction' => $prediction,
            'nearest' => $nearest
        ]);

        // ✅ REDIRECT DENGAN ANCHOR YANG BENAR
        return redirect()->route('dataset.index')->withFragment('prediction-result');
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

    public function clear()
    {
        // Hapus semua dataset milik user yang login (kecuali prediksi)
        Auth::user()->datasets()
            ->delete();

        return redirect()->route('dataset.index')
            ->with('success', 'Semua data dataset berhasil dihapus!');
    }
}
