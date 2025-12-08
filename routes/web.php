<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DatasetController;

Route::get('/', function () {
    return redirect('/dataset');
});

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');

// Menampilkan data dataset dan form input
Route::get('/dataset', [DatasetController::class, 'index'])->name('dataset.index');

Route::get('/dataset/create', [DatasetController::class, 'create'])->name('dataset.create');

// Menyimpan data dataset
Route::post('/dataset', [DatasetController::class, 'store'])->name('dataset.store');

// Melakukan prediksi KNN
Route::post('/predict', [DatasetController::class, 'predict'])->name('dataset.predict');
