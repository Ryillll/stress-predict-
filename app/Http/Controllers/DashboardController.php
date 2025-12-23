<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dataset;
use App\Models\User; // ← Tambahkan ini
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        // Total dataset user
        $totalDataset = $user->datasets()->count();

        // Assessment hari ini (query langsung ke DB)
        $assessmentHariIni = $user->datasets()
            ->whereDate('created_at', Carbon::today())
            ->count();

        // Prediksi terakhir (ambil 1 data terbaru)
        $latest = $user->datasets()
            ->latest('created_at')
            ->first();

        $latestStressScore = $latest ? $latest->stress_score : 0;
        $lastPredictedAt = $latest ? $latest->created_at->format('d M Y, H:i') : '—';

        // Status stres & kelelahan terakhir
        $statusStres = $latest ? $this->getStatusLabel($latest->stress_score) : '—';
        $statusKelelahan = $latest ? $this->getStatusLabel($latest->kelelahan_fisik) : '—';

        return view('dashboard.index', compact(
            'totalDataset',
            'assessmentHariIni',
            'latestStressScore',
            'lastPredictedAt',
            'statusStres',
            'statusKelelahan'
        ));
    }

    private function getStatusLabel(int $score): string
    {
        if ($score >= 4) return 'Berat';
        if ($score == 3) return 'Sedang';
        return 'Ringan';
    }
}
