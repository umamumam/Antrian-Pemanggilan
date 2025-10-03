<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AntrianController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Routes untuk Antrian (bisa diakses tanpa login)
Route::prefix('antrian')->group(function () {
    Route::get('/', [AntrianController::class, 'index'])->name('antrian.index');
    Route::post('/ambil', [AntrianController::class, 'ambilAntrian'])->name('antrian.ambil');
    Route::get('/cetak/{id}', [AntrianController::class, 'cetakAntrian'])->name('antrian.cetak');
    Route::get('/dashboard', [AntrianController::class, 'dashboard'])->name('antrian.dashboard');
    Route::get('/monitor', [AntrianController::class, 'monitor'])->name('antrian.monitor');
});

// Routes yang butuh authentication
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
Route::post('/antrian/{id}/panggil', [AntrianController::class, 'panggilAntrian'])->name('antrian.panggil');
Route::post('/antrian/{id}/selesai', [AntrianController::class, 'selesaiAntrian'])->name('antrian.selesai');
Route::post('/antrian/{id}/panggil-ulang', [AntrianController::class, 'panggilUlangAntrian'])->name('antrian.panggil_ulang');

