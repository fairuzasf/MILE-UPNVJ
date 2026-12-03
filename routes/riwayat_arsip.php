<?php

use App\Http\Controllers\ReportArchiveController;
use App\Http\Controllers\SubmissionVersionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    // Riwayat Versi Dokumen
    Route::get('/riwayat-dokumen', [SubmissionVersionController::class, 'index'])->name('versions.index');
    Route::get('/riwayat-dokumen/{submission}', [SubmissionVersionController::class, 'show'])->name('versions.show');
    Route::post('/riwayat-dokumen/{submission}/versi', [SubmissionVersionController::class, 'store'])->name('versions.store');
    Route::get('/versi/{version}/unduh', [SubmissionVersionController::class, 'download'])->name('versions.download');

    // Arsip Laporan PJBL (CRUD + Cari + Unduh + Ringkasan)
    Route::get('/arsip-laporan/ringkasan', [ReportArchiveController::class, 'summary'])->name('archives.summary');
    Route::resource('/arsip-laporan', ReportArchiveController::class)
        ->parameters(['arsip-laporan' => 'archive'])
        ->names('archives');
    Route::get('/arsip-laporan/{archive}/unduh', [ReportArchiveController::class, 'download'])->name('archives.download');
});
