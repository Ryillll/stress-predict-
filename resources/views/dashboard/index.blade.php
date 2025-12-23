@extends('layouts.app')

@section('content')

<div class="welcome-box mb-4">
    <h2>Selamat Datang di Dashboard</h2>
    <p>
        Kelola dan pantau tingkat stres dan kelelahan akademikmu secara real-time.<br>
        <i>note:</i> hasil prediksi bersifat indikatif dan tidak menggantikan nasihat profesional.
    </p>
    <a href="{{ route('dataset.index') }}" class="btn bg-indigo-600 text-white hover:bg-indigo-700 py-2 px-4 rounded-lg mt-2">
        Mulai Self-Assessment
    </a>
</div>

<!-- Ringkasan Card -->
<div class="row g-4">
    <!-- Assessment Hari Ini -->
    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5>Assessment Hari Ini</h5>
                <h1 class="text-primary">{{ $assessmentHariIni }}</h1>
                <small class="text-muted">Jumlah data hari ini</small>
            </div>
        </div>
    </div>

    <!-- Status Stres -->
    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5>Status Stres</h5>
                <h1 class="text-danger">{{ $statusStres }}</h1>
                <small class="text-muted">Berdasarkan prediksi terakhir</small>
            </div>
        </div>
    </div>

    <!-- Status Kelelahan -->
    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5>Status Kelelahan</h5>
                <h1 class="text-warning">{{ $statusKelelahan }}</h1>
                <small class="text-muted">Berdasarkan prediksi terakhir</small>
            </div>
        </div>
    </div>

    <!-- Total Dataset -->
    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5>Total Dataset</h5>
                <h1 class="text-success">{{ $totalDataset }}</h1>
                <small class="text-muted">Asesmen milik Anda</small>
            </div>
        </div>
    </div>
</div>

<!-- Grafik & Aksi Cepat -->
<div class="row g-4 mt-4">
    <div class="col-md-8">
        <div class="card shadow-sm p-3">
            <h5>Grafik Stres Mingguan</h5>
            <canvas id="chartStress"></canvas>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm p-3">
            <h5>Aksi Cepat</h5>
            <a href="{{ route('dataset.index') }}" class="btn btn-primary w-100 mb-2">Kelola Dataset</a>
            <a href="{{ route('dataset.create') }}" class="btn btn-outline-primary w-100 mb-2">Tambah Data Baru</a>
            <a href="{{ route('report.index') }}" class="btn btn-info w-100">Lihat Riwayat Analisis</a>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('chartStress');
        if (ctx) {
            // Data dummy untuk 6 hari + data terakhir
            const latestScore = { $latestStressScore };
            const data = [3.0, 3.5, 4.0, 3.8, 4.2, 3.9, latestScore];

            new Chart(ctx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                    datasets: [{
                        label: 'Level Stres',
                        data,
                        borderWidth: 2,
                        borderColor: '#4f46e5',
                        backgroundColor: 'rgba(79,70,229,0.1)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 5
                        }
                    }
                }
            });
        }
    });
</script>
@endpush

@endsection