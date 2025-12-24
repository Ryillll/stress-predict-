@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-5 text-center">
        <h1 class="display-5 fw-bold text-dark">Academic Fatigue Prediction</h1>
        <p class="text-muted">Prediksi tingkat stres dan kelelahan akademik menggunakan metode K-Nearest Neighbors (KNN)</p>
    </div>

    {{-- ✅ ALERT HASIL PREDIKSI DI ATAS --}}
    @if(session('prediction_result'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" id="prediction-result" role="alert">
        <h4 class="alert-heading mb-3">Hasil Prediksi:
            <span class="text-danger">{{ session('prediction_result.prediction') }}</span>
        </h4>
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kategori</th>
                        <th>Jarak Euclidean</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(session('prediction_result.nearest') as $n)
                    <tr>
                        <td>
                            <span class="badge bg-success">{{ $n['kategori'] }}</span>
                        </td>
                        <td>{{ number_format($n['distance'], 4) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('success') && !session('prediction_result'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Form Prediksi -->
    <div class="card mb-5 shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-success bg-opacity-10 py-3">
            <h3 class="mb-0 text-success fw-bold">
                <i class="fas fa-brain me-2"></i> Prediksi Stres & Kelelahan
            </h3>
        </div>
        <div class="card-body p-4 p-md-5">
            <form id="formPredict" action="{{ route('dataset.predict') }}" method="POST">
                @csrf

                @php
                $fields_satu = ['jam_tidur','jam_belajar','screen_time','tugas_mingguan'];
                $fields_dua = ['aktif_organisasi','stress_score','kualitas_tidur','kelelahan_fisik'];
                @endphp

                <div class="row g-4">
                    {{-- INPUT 1–24 JAM --}}
                    @foreach($fields_satu as $field)
                    <div class="col-md-3">
                        <label class="form-label fw-medium text-dark">{{ ucfirst(str_replace('_',' ',$field)) }}</label>
                        <input type="number"
                            name="{{ $field }}"
                            class="form-control form-control-lg border-success border-opacity-25 focus-ring focus-ring-success focus-ring-opacity-25"
                            placeholder="1–24"
                            min="1"
                            max="24"
                            required>
                    </div>
                    @endforeach

                    {{-- INPUT 1–5 --}}
                    @foreach($fields_dua as $field)
                    <div class="col-md-3">
                        <label class="form-label fw-medium text-dark">{{ ucfirst(str_replace('_',' ',$field)) }}</label>
                        <input type="number"
                            name="{{ $field }}"
                            class="form-control form-control-lg border-success border-opacity-25 focus-ring focus-ring-success focus-ring-opacity-25"
                            placeholder="1–5"
                            min="1"
                            max="5"
                            required>
                    </div>
                    @endforeach

                    {{-- INPUT K --}}
                    <div class="col-md-3">
                        <label class="form-label fw-medium text-dark">Jumlah Tetangga (K)</label>
                        <input type="number"
                            name="k"
                            class="form-control form-control-lg border-success border-opacity-25 focus-ring focus-ring-success focus-ring-opacity-25"
                            placeholder="3"
                            min="1"
                            max="{{ $datasets->count() ?: 1 }}"
                            required>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-success btn-lg px-5 py-2 fw-bold shadow">
                        <i class="fas fa-magic me-2"></i> Prediksi Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-success bg-opacity-10 py-3 d-flex justify-content-between align-items-center flex-wrap">
            <h3 class="mb-0 text-success fw-bold">
                <i class="fas fa-database me-2"></i> Dataset Anda
            </h3>
            <div class="mt-2 mt-md-0">
                <a href="{{ route('dataset.create') }}" class="btn btn-outline-success me-2">
                    <i class="fas fa-plus-circle me-1"></i> Tambah Data
                </a>
                <a href="{{ route('dataset.import') }}" class="btn btn-success">
                    <i class="fas fa-file-import me-1"></i> Import Data
                </a>
                <form action="{{ route('dataset.clear') }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Yakin ingin menghapus SEMUA data dataset? Aksi ini tidak bisa dibatalkan!')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash-alt me-1"></i> Hapus Data
                    </button>
                </form>
            </div>
        </div>

        <div class="card-body p-0">
            @if($datasets->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="fas fa-folder-open fa-3x mb-3 text-success opacity-50"></i>
                <p class="mb-0">Belum ada data. Silakan tambah atau impor dataset.</p>
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-success bg-success bg-opacity-10">
                        <tr>
                            <th>ID</th>
                            @foreach($fields as $field)
                            <th>{{ ucfirst(str_replace('_',' ',$field)) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($datasets as $data)
                        <tr class="align-middle">
                            <td class="fw-bold">{{ $data->id }}</td>
                            @foreach($fields as $field)
                            <td>{{ $data->$field }}</td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

            <div class="card-footer bg-light text-muted py-3 text-center">
                Total data: <strong class="text-success">{{ $datasets->count() }}</strong>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .focus-ring:focus {
        outline: 0;
        box-shadow: 0 0 0 0.25rem rgba(40, 167, 69, 0.25) !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
{{-- ✅ AUTO-SCROLL KE HASIL PREDIKSI --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (window.location.hash === '#prediction-result') {
            document.getElementById('prediction-result').scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
</script>
<script>
    document.querySelectorAll('.form-control').forEach(input => {
        input.addEventListener('input', function() {
            const min = parseInt(this.min);
            const max = parseInt(this.max);
            const val = parseInt(this.value);
            if (val < min || val > max) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });
    });
</script>
@endpush

@endsection