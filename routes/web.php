<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PengajuanIzinController; // Tambahkan ini untuk mengimpor controller PengajuanIzin
use App\Http\Controllers\DokumenRevisiController; // Impor controller Riwayat Dokumen (Attar)
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\DeadlineController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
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
    Route::patch('/pengajuan-izin/{izin}/verifikasi', [PengajuanIzinController::class, 'verifikasi'])->name('izin.verifikasi'); //untuk verifikasi pengajuan izin oleh admin
    Route::delete('/pengajuan-izin/{izin}', [PengajuanIzinController::class, 'destroy'])->name('izin.destroy'); // untuk menghapus pengajuan izin yang gagal


    // Rute untuk riwayat versi dokumen & arsip PJBL (Fitur 4 - Attar)
    Route::get('/arsip-dokumen', [DokumenRevisiController::class, 'arsip'])->name('riwayat.arsip');
    Route::get('/dokumen/{dokumenId}', [DokumenRevisiController::class, 'showDokumen'])->name('dokumen.show');
    Route::post('/dokumen/{dokumenId}/revisi', [DokumenRevisiController::class, 'store'])->name('riwayat.store');
    Route::put('/revisi/{id}', [DokumenRevisiController::class, 'update'])->name('riwayat.update');
    Route::delete('/revisi/{id}', [DokumenRevisiController::class, 'destroy'])->name('riwayat.destroy');
    Route::get('/revisi/{id}/download', [DokumenRevisiController::class, 'download'])->name('riwayat.download');

    // Pengumuman & Deadline (Akses baca untuk semua user login)
    Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/deadline', [DeadlineController::class, 'index'])->name('deadlines.index');

    // Tambah, hapus, dan kirim pengingat (Khusus Admin & Dosen)
    Route::middleware(['role:admin,dosen'])->group(function () {
        Route::post('/pengumuman', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::delete('/pengumuman/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

        Route::post('/deadline', [DeadlineController::class, 'store'])->name('deadlines.store');
        Route::post('/deadline/{deadline}/remind', [DeadlineController::class, 'remind'])->name('deadlines.remind');
        Route::delete('/deadline/{deadline}', [DeadlineController::class, 'destroy'])->name('deadlines.destroy');
    });

});

require __DIR__.'/auth.php';
require __DIR__.'/registration.php';
require __DIR__.'/riwayat_arsip.php';
require __DIR__.'/submissions.php';