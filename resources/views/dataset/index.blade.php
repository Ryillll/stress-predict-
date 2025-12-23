@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h2 class="mb-4">Academic Fatigue Prediction</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Form Prediksi -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Prediksi Kelelahan & Stres</div>
        <div class="card-body">

            <form id="formPredict" action="{{ route('dataset.predict') }}" method="POST">
                @csrf

                @php
                $fields_satu = ['jam_tidur','jam_belajar','screen_time','tugas_mingguan'];
                $fields_dua = ['aktif_organisasi','stress_score','kualitas_tidur','kelelahan_fisik'];
                @endphp

                <div class="row">

                    {{-- INPUT 1–24 JAM --}}
                    @foreach($fields_satu as $field)
                    <div class="col-md-3 mb-3">
                        <label>{{ ucfirst(str_replace('_',' ',$field)) }}</label>
                        <input type="number"
                            name="{{ $field }}"
                            class="form-control input-jam"
                            placeholder="range 1–24"
                            min="1"
                            max="24"
                            required>
                    </div>
                    @endforeach

                    {{-- INPUT 1–5 --}}
                    @foreach($fields_dua as $field)
                    <div class="col-md-3 mb-3">
                        <label>{{ ucfirst(str_replace('_',' ',$field)) }}</label>
                        <input type="number"
                            name="{{ $field }}"
                            class="form-control input-range"
                            placeholder="range 1–5"
                            min="1"
                            max="5"
                            required>
                    </div>
                    @endforeach

                    {{-- INPUT K --}}
                    <div class="col-md-3 mb-3">
                        <label>Jumlah Tetangga (K)</label>
                        <input type="number"
                            name="k"
                            class="form-control"
                            placeholder="3"
                            min="1"
                            max="{{ $datasets->count() }}"
                            required>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Prediksi</button>
            </form>

            @if(isset($prediction))
            <hr>
            <h4>Hasil Prediksi: <span class="text-danger">{{ $prediction }}</span></h4>

            <h5>Data Terdekat</h5>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Kategori</th>
                            <th>Jarak</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($nearest as $n)
                        <tr>
                            <td>{{ $n['kategori'] }}</td>
                            <td>{{ number_format($n['distance'],2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

        </div>
    </div>

    <!-- Tabel Data Mahasiswa -->
    <div class="card">
        <div class="card-header">
            Data Mahasiswa (Total: {{ $datasets->count() }})
            <a href="/dataset/create" class="btn btn-primary btn-sm float-end">Tambah Data Baru</a>
            <a href="/dataset/import" class="btn btn-success btn-sm float-end me-2">
                Import Data
            </a>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        @foreach($fields as $field)
                        <th>{{ ucfirst(str_replace('_',' ',$field)) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($datasets as $data)
                    <tr>
                        <td>{{ $data->id }}</td>
                        @foreach($fields as $field)
                        <td>{{ $data->$field }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
    // ====== VALIDASI REAL-TIME 1–24 ======
    document.querySelectorAll('.input-jam').forEach(input => {

        let error = document.createElement('small');
        error.classList.add('text-danger', 'd-block');
        input.parentNode.appendChild(error);

        input.addEventListener('input', function() {
            if (this.value === "") {
                error.textContent = "";
                this.classList.remove("is-invalid");
                return;
            }

            if (this.value < 1 || this.value > 24) {
                this.classList.add("is-invalid");
                error.textContent = "Nilai harus 1–24!";
            } else {
                this.classList.remove("is-invalid");
                error.textContent = "";
            }
        });
    });

    // ====== VALIDASI REAL-TIME 1–5 ======
    document.querySelectorAll('.input-range').forEach(input => {

        let error = document.createElement('small');
        error.classList.add('text-danger', 'd-block');
        input.parentNode.appendChild(error);

        input.addEventListener('input', function() {
            if (this.value === "") {
                error.textContent = "";
                this.classList.remove("is-invalid");
                return;
            }

            if (this.value < 1 || this.value > 5) {
                this.classList.add("is-invalid");
                error.textContent = "Nilai harus 1–5!";
            } else {
                this.classList.remove("is-invalid");
                error.textContent = "";
            }
        });
    });
</script>

@endsection