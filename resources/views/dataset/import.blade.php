@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-dark mb-2">Import Dataset Stres</h2>
                <p class="text-muted">
                    Unggah file <code>.csv</code> atau <code>.xlsx</code> untuk memperbarui data pelatihan.
                </p>
            </div>

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                @foreach ($errors->all() as $error)
                {{ $error }}<br>
                @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('dataset.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label for="file" class="form-label fw-medium text-dark">File Dataset</label>
                            <div class="d-flex align-items-center justify-content-center border rounded-3 p-4 bg-light bg-opacity-25"
                                style="cursor: pointer; min-height: 140px;"
                                onclick="document.getElementById('file').click()">
                                <div class="text-center">
                                    <i class="fas fa-file-upload fa-2x text-primary mb-2"></i>
                                    <p class="text-muted mb-0 small">Klik untuk memilih file</p>
                                    <p class="text-muted small mt-1">
                                        Format: <strong>CSV</strong> atau <strong>Excel</strong>
                                    </p>
                                </div>
                                <input type="file" name="file" id="file" required class="d-none" accept=".csv,.xlsx,.xls">
                            </div>
                            <div class="form-text text-muted mt-2">
                                Dukungan format: <code>.csv</code>, <code>.xlsx</code>, <code>.xls</code> | Maks: 2MB
                            </div>
                        </div>

                        <div class="text-center mb-4">
                            <a href="{{ asset('templates/template-dataset-stress.xlsx') }}"
                                class="btn btn-sm btn-outline-primary"
                                download>
                                <i class="fas fa-download me-1"></i> Unduh Template Excel
                            </a>
                            <p class="text-muted small mt-2">
                                Isi data di Excel, lalu unggah langsung (tidak perlu konversi)
                            </p>
                        </div>

                        <div class="alert alert-light border rounded-3 p-3 mt-4">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                <strong>Petunjuk:</strong> Pastikan header kolom sesuai template. Sistem akan membaca data secara otomatis.
                            </small>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="{{ route('dataset.index') }}" class="btn btn-outline-secondary px-4">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-upload me-1"></i> Impor Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .card {
        transition: box-shadow 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
    }
</style>
@endsection

@section('scripts')
{{-- Gunakan CDN Font Awesome gratis --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js" crossorigin="anonymous"></script>
@endsection