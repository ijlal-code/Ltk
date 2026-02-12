<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LtkController;

Route::get('/', function () {
    return redirect()->route('ltk.index');
});

// Route untuk Download PDF (Letakkan SEBELUM resource route)
Route::get('ltk/{id}/pdf', [LtkController::class, 'downloadPDF'])->name('ltk.pdf');

// Route Resource utama LTK (index, create, store, dll)
Route::resource('ltk', LtkController::class);