<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PengajuanIzinController; // Tambahkan ini untuk mengimpor controller PengajuanIzin
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute untuk pengajuan izin
    Route::get('/pengajuan-izin', [PengajuanIzinController::class, 'index'])->name('izin.index');
    Route::post('/pengajuan-izin', [PengajuanIzinController::class, 'store'])->name('izin.store');
    Route::get('/pengajuan-izin/{izin}/download', [PengajuanIzinController::class, 'download'])->name('izin.download'); //untuk mengunduh file pengajuan izin
    Route::delete('/pengajuan-izin/{izin}', [PengajuanIzinController::class, 'destroy'])->name('izin.destroy'); // untuk menghapus pengajuan izin yang gagal
});

require __DIR__.'/auth.php';
require __DIR__.'/registration.php';
