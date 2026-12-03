<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;

//Mahasiswa
Route::middleware('auth')->group(function () {
    Route::get('/kegiatan', [EventController::class, 'index'])->name('events.index');
    Route::post('/kegiatan/{event}/daftar', [RegistrationController::class, 'store'])->name('registrations.store');
    Route::get('/kegiatan-saya', [RegistrationController::class, 'mine'])->name('registrations.mine');
    Route::delete('/kegiatan-saya/{registration}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');
});

//Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('events', Admin\EventController::class)->except('show');
    Route::get('events/{event}/peserta', [Admin\RegistrationController::class, 'index'])->name('registrations.index');
    Route::patch('registrations/{registration}', [Admin\RegistrationController::class, 'update'])->name('registrations.update');
    Route::get('events/{event}/export', [Admin\RegistrationController::class, 'export'])->name('registrations.export');
    Route::get('ringkasan', [Admin\SummaryController::class, 'index'])->name('summary');
});