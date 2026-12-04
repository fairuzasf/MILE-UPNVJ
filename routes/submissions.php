<?php

use App\Http\Controllers\RevisionController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/pengajuan-dokumen', [SubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/pengajuan-dokumen/unggah', [SubmissionController::class, 'create'])->name('submissions.create');
    Route::post('/pengajuan-dokumen', [SubmissionController::class, 'store'])->name('submissions.store');
    Route::get('/pengajuan-dokumen/{submission}', [SubmissionController::class, 'show'])->name('submissions.show');
    Route::post('/pengajuan-dokumen/{submission}/revisi', [RevisionController::class, 'store'])
        ->name('submissions.revisions.store');
});