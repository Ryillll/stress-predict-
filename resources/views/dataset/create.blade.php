<!DOCTYPE html>
<html>

<head>
    <title>Tambah Data Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body,
        html {
            height: 100%;
        }

        .fullscreen-form {
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f8f9fa;
        }

        .form-card {
            width: 90%;
            max-width: 900px;
        }
    </style>
</head>

<body>
    <div class="fullscreen-form">
        <div class="card form-card shadow">
            <div class="card-header bg-primary text-white">
                <h3>Tambah Data Mahasiswa</h3>
            </div>

            <div class="card-body">
                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form id="formCreate" action="{{ route('dataset.store') }}" method="POST">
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
                                placeholder="1–24 jam"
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
                                placeholder="1–5"
                                min="1"
                                max="5"
                                required>
                        </div>
                        @endforeach

                        {{-- KATEGORI --}}
                        <div class="col-md-3 mb-3">
                            <label>Kategori</label>
                            <select name="kategori" class="form-control" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="ringan">Ringan</option>
                                <option value="sedang">Sedang</option>
                                <option value="berat">Berat</option>
                            </select>
                        </div>

                    </div>

                    <div class="mt-3 d-flex justify-content-between">
                        <a href="{{ route('dataset.index') }}" class="btn btn-danger">Kembali</a>
                        <button type="submit" class="btn btn-success">Simpan Data</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        document.getElementById('formCreate').addEventListener('submit', function(e) {

            // Validasi 1–24 jam
            let inputJam = document.querySelectorAll('.input-jam');
            for (let x of inputJam) {
                if (x.value < 1 || x.value > 24) {
                    alert("Input " + x.name + " harus di antara 1–24 jam!");
                    e.preventDefault();
                    return;
                }
            }

            // Validasi 1–5
            let inputRange = document.querySelectorAll('.input-range');
            for (let y of inputRange) {
                if (y.value < 1 || y.value > 5) {
                    alert("Input " + y.name + " hanya boleh 1–5!");
                    e.preventDefault();
                    return;
                }
            }

        });
    </script>
</body>

</html>