<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LtkController;

Route::get('/', function () {
    return redirect()->route('ltk.index');
});

// ROUTE UNTUK UMUM (Public)
Route::get('ltk/{id}/pdf', [LtkController::class, 'downloadPDF'])->name('ltk.pdf');
Route::resource('ltk', LtkController::class);

// ROUTE KHUSUS ADMIN (Akses tanpa login via URL /admin/...)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('ltk/{id}/pdf', [LtkController::class, 'downloadPDF'])->name('ltk.pdf');
    Route::resource('ltk', LtkController::class);
});