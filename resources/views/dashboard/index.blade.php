@extends('layouts.app')

@section('content')

<div class="welcome-box mb-4">
    <h2>Selamat Datang di Dashboard</h2>
    <p>
        Kelola dan pantau tingkat stres dan kelelahan akademikmu secara real-time <br>
        <i>note:</i> hasil prediksi bersifat indikatif dan tidak menggantikan nasihat profesional.
    </p>
    <a href="{{ route('dataset.index') }}" class="btn bg-white text-indigo-700 hover:bg-gray-100 py-2 px-4 rounded-lg mt-2">Mulai Self-Assessment</a>
</div>

<!-- Ringkasan Card -->
<div class="row g-4">
    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5>Assessment Hari Ini</h5>
                <h1 class="text-primary">—</h1>
                <small class="text-muted">Belum ada data</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5>Status Stres</h5>
                <h1 class="text-danger">—</h1>
                <small class="text-muted">Tidak ada hasil</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5>Status Kelelahan</h5>
                <h1 class="text-warning">—</h1>
                <small class="text-muted">Tidak ada hasil</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5>Total Dataset</h5>
                <h1 class="text-success">{{ \App\Models\Dataset::count() }}</h1>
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
            <a href="/dataset" class="btn btn-primary w-100 mb-2">Kelola Dataset</a>
            <a href="/dataset/create" class="btn btn-outline-primary w-100 mb-2">Tambah Data Baru</a>
            <a href="/dashboard" class="btn btn-secondary w-100">Refresh Dashboard</a>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('chartStress');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            datasets: [{
                label: 'Level Stres',
                data: [5, 5, 4, 4, 5, 5, 4],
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
            }
        }
    });
</script>

@endsection