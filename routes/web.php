<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DatasetController;
use App\Http\Controllers\ReportController;

// Route publik
Route::get('/', function () {
    return redirect('/login');
});

// Route login
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Route logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

// Route yang hanya untuk user login
Route::middleware('auth')->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/report', [ReportController::class, 'index'])->name('report.index');

    // ✅ Route prediksi HARUS ADA
    Route::post('/predict', [DatasetController::class, 'predict'])->name('dataset.predict');

    // Route lain tetap ada
    Route::get('/dataset', [DatasetController::class, 'index'])->name('dataset.index');
    Route::get('/dataset/create', [DatasetController::class, 'create'])->name('dataset.create');
    Route::post('/dataset', [DatasetController::class, 'store'])->name('dataset.store');
    Route::get('/dataset/import', [DatasetController::class, 'showImport'])->name('dataset.import');
    Route::post('/dataset/import', [DatasetController::class, 'import'])->name('dataset.import.process');
    Route::get('/report', [ReportController::class, 'index'])->name('report.index');
    Route::delete('/dataset/clear', [DatasetController::class, 'clear'])->name('dataset.clear');
    Route::delete('/report/clear', [ReportController::class, 'clear'])->name('report.clear');
});
