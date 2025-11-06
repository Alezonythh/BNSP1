<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KelasBusController;
use App\Http\Controllers\HargaController;
use App\Http\Controllers\PemesananController;

// Routes diminta
Route::get('/', [HomeController::class, 'index']);
Route::get('/kelas-bus', [KelasBusController::class, 'index']);
Route::get('/harga', [HargaController::class, 'index']);
Route::get('/pesan', [PemesananController::class, 'create']);
Route::post('/pesan', [PemesananController::class, 'store']);
Route::get('/pemesanans', [PemesananController::class, 'index']);
Route::get('/pemesanans/{id}', [PemesananController::class, 'show']);


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
