@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2>Riwayat Hasil Prediksi</h2>

    </div>
    <p class="text-muted mb-4">
        Berikut adalah seluruh hasil prediksi stres yang pernah Anda lakukan.
    </p>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('dataset.index') }}" class="btn btn-success">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <form action="{{ route('report.clear') }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus seluruh riwayat prediksi?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash me-1"></i> Hapus History
            </button>
        </form>
    </div>

    @if($predictions->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-clipboard-x fs-1 text-muted mb-3"></i>
        <h5>Belum ada riwayat prediksi.</h5>
        <p class="text-muted">Silakan lakukan prediksi terlebih dahulu.</p>
        <a href="{{ route('dataset.index') }}" class="btn btn-success">+ Lakukan Prediksi</a>
    </div>
    @else
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-success">
                <tr>
                    <th>No</th>
                    <th>Tanggal & Waktu</th>
                    <th>Hasil Prediksi</th>
                    <th>Jam Tidur</th>
                    <th>Jam Belajar</th>
                    <th>Screen Time</th>
                    <th>Tugas Mingguan</th>
                    <th>Stress Score Input</th>
                </tr>
            </thead>
            <tbody>
                @foreach($predictions as $index => $pred)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $pred->created_at->format('d M Y, H:i') }}</td>
                    <td>
                        @if($pred->hasil_prediksi == 'ringan')
                        <span class="badge bg-success">Ringan</span>
                        @elseif($pred->hasil_prediksi == 'sedang')
                        <span class="badge bg-warning text-dark">Sedang</span>
                        @else
                        <span class="badge bg-danger">Berat</span>
                        @endif
                    </td>
                    <td>{{ $pred->jam_tidur }}</td>
                    <td>{{ $pred->jam_belajar }}</td>
                    <td>{{ $pred->screen_time }}</td>
                    <td>{{ $pred->tugas_mingguan }}</td>
                    <td>{{ $pred->stress_score }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4 p-3 bg-light rounded">
        <small class="text-muted">
            <i class="bi bi-info-circle me-1"></i>
            Total prediksi: <strong>{{ $predictions->count() }}</strong>
        </small>
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .table th,
    .table td {
        vertical-align: middle;
    }
</style>
@endpush