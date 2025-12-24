<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Prediction;

class ReportController extends Controller
{
    public function index()
    {
        // ✅ Ambil dari tabel PREDICTIONS (bukan datasets)
        $predictions = Auth::user()->predictions()->latest()->get();

        // ✅ Kirim variabel $predictions (SESUAI NAMA DI VIEW)
        return view('report.index', compact('predictions'));

    }

    public function clear()
    {
        // Hapus semua prediksi milik user yang login
        Auth::user()->predictions()->delete();

        return redirect()->route('report.index')->with('success', 'Riwayat prediksi berhasil dihapus!');
    }
}
