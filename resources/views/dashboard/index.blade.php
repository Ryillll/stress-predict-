<!DOCTYPE html>
<html lang="en">

<head>

    @include('dashboard.header')

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Stress & Fatigue Predictor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
        }

        .card {
            border-radius: 12px;
        }

        .welcome-box {
            background: linear-gradient(135deg, #4f46e5, #3b82f6);
            color: white;
            border-radius: 16px;
            padding: 30px;
        }
    </style>
</head>

<body class="p-4 ">
    <!-- Header -->
    <div class="welcome-box mb-4">
        <h2>Selamat Datang di Dashboard</h2>
        <p>Kelola dan pantau tingkat stres dan kelelahan akademikmu secara real-time <br>
            <i>note:</i> hasil prediksi bersifat indikatif dan tidak menggantikan nasihat profesional.
        </p>

        <a href="{{ route('dataset.index') }}" class="btn btn-light">
            Mulai Self-Assessment
        </a>
    </div>


    <div class="container">
        <div class="row g-4">

            <!-- Kartu Ringkasan -->
            <div class="col-md-3">
                <div class="card shadow-sm p-3 text-center">
                    <h5>Assessment Hari Ini</h5>
                    <h1 class="text-primary">—</h1>
                    <small class="text-muted">Belum ada data</small>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm p-3 text-center">
                    <h5>Status Stres</h5>
                    <h1 class="text-danger">—</h1>
                    <small class="text-muted">Tidak ada hasil</small>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm p-3 text-center">
                    <h5>Status Kelelahan</h5>
                    <h1 class="text-warning">—</h1>
                    <small class="text-muted">Tidak ada hasil</small>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm p-3 text-center">
                    <h5>Total Dataset</h5>
                    <h1 class="text-success">{{ \App\Models\Dataset::count() }}</h1>
                </div>
            </div>

        </div>

        <!-- Bagian Grafik atau Aktivitas -->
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
    </div>

    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('chartStress');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                datasets: [{
                    label: 'Level Stres',
                    data: [5, 5, 4, 4, 5, 5, 4],
                    borderWidth: 2
                }]
            }
        });
    </script>

</body>

</html>