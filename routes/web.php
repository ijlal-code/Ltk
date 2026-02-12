<?php

use App\Http\Controllers\LtkController;
use Illuminate\Support\Facades\Route;

// Pastikan route ini ada di dalam middleware auth jika ingin diproteksi login
// Route::middleware(['auth'])->group(function () {

    // Route untuk Download PDF (Penting: taruh sebelum resource)
    Route::get('ltk/{id}/pdf', [LtkController::class, 'downloadPDF'])->name('ltk.pdf');

    // Route Resource standar (index, create, store, dll)
    Route::resource('ltk', LtkController::class);

// });