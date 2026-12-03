<?php

use App\Http\Controllers\ReportArchiveController;
use App\Http\Controllers\SubmissionVersionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    // Arsip Laporan PJBL
    Route::get('/arsip-laporan', [ReportArchiveController::class, 'index'])->name('archives.index');
    Route::get('/arsip-laporan/{id}/download', [ReportArchiveController::class, 'download'])->name('archives.download');

    // Riwayat Versi Dokumen
    Route::get('/riwayat-dokumen', [SubmissionVersionController::class, 'index'])->name('versions.index');
    Route::get('/dokumen/{submissionId}/riwayat', [SubmissionVersionController::class, 'show'])->name('versions.show');
    Route::post('/dokumen/{submissionId}/riwayat', [SubmissionVersionController::class, 'store'])->name('versions.store');
    Route::get('/riwayat/{id}/download', [SubmissionVersionController::class, 'download'])->name('versions.download');
    Route::delete('/riwayat/{id}', [SubmissionVersionController::class, 'destroy'])->name('versions.destroy');
});