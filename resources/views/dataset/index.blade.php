<!DOCTYPE html>
<html>

<head>
    <title>Academic Fatigue Prediction</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-5">

        <h2>Academic Fatigue Prediction</h2>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif



        <!-- Form Prediksi -->
        <div class="card mb-4">
            <div class="card-header">Prediksi Kelelahan & Stres</div>
            <div class="card-body">
                <form action="{{ route('dataset.predict') }}" method="POST">
                    @csrf

                    <div class="row">
                        @foreach(array_slice($fields,0,8) as $field)
                        <div class="col-md-3 mb-3">
                            <label>{{ ucfirst(str_replace('_',' ',$field)) }}</label>
                            <input type="number" name="{{ $field }}" class="form-control" placeholder="Masukkan angka"
                                required>
                        </div>
                        @endforeach

                        <div class="col-md-3 mb-3">
                            <label>Jumlah Tetangga (K)</label>
                            <input type="number" name="k" class="form-control" placeholder="3"
                                min="1" max="{{ $datasets->count() }}" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success">Prediksi</button>
                </form>

                @if(isset($prediction))
                <hr>
                <h4>Hasil Prediksi: <span class="text-danger">{{ $prediction }}</span></h4>

                <h5>Data Terdekat</h5>
                <table class="table table-bordered">
                    <thead>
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
                @endif

            </div>
        </div>


        <!-- Tabel Data -->
        <div class="card">
            <div class="card-header">Data Mahasiswa
                (Total: {{ $datasets->count() }})
                <a href="/dataset/create" class="btn btn-primary btn-sm float-end">Tambah Data Baru</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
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


    <!-- VALIDASI INPUT -->
    <script>
        document.getElementById('formCreate').addEventListener('submit', function(e) {

            let inputJam = document.querySelectorAll('.input-jam');
            for (let x of inputJam) {
                if (x.value < 1 || x.value > 24) {
                    alert("Input " + x.name + " harus di antara 1–24 jam!");
                    e.preventDefault();
                    return;
                }
            }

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

</html>c