@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Riwayat Analisis Stres</h2>
    <p class="text-muted mb-4">
        Berikut adalah seluruh asesmen stres yang pernah Anda lakukan.
    </p>

    <!-- Tempat card ringkasan nanti -->

    <!-- Tabel riwayat -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Jam Tidur</th>
                    <th>Jam Belajar</th>
                    <th>Screen Time</th>
                    <th>Tugas Mingguan</th>
                    <th>Aktif Organisasi</th>
                    <th>Stress Score</th>
                    <th>Kualitas Tidur</th>
                    <th>Kelelahan Fisik</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if($datasets->isEmpty())
                <tr>
                    <td colspan="11" class="text-center">Belum ada data asesmen.</td>
                </tr>
                @else
                @foreach($datasets as $data)
                <tr>
                    <td>{{ $data->created_at->format('d M Y, H:i') }}</td>
                    <td>{{ $data->jam_tidur }}</td>
                    <td>{{ $data->jam_belajar }}</td>
                    <td>{{ $data->screen_time }}</td>
                    <td>{{ $data->tugas_mingguan }}</td>
                    <td>{{ $data->aktif_organisasi }}</td>
                    <td>{{ $data->stress_score }}</td>
                    <td>{{ $data->kualitas_tidur }}</td>
                    <td>{{ $data->kelelahan_fisik }}</td>
                    <td>{{ ucfirst($data->kategori) }}</td>
                    <td>
                        <a href="#" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                    </td>
                </tr>
                @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection