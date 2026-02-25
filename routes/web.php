<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LtkController;
use App\Http\Controllers\AdminController; // Tambahkan ini

Route::get('/', function () {
    return redirect()->route('ltk.index');
});

// ROUTE UNTUK UMUM (Public)
Route::get('ltk/{id}/pdf', [LtkController::class, 'downloadPDF'])->name('ltk.pdf');
Route::resource('ltk', LtkController::class);

// ROUTE KHUSUS ADMIN (Akses tanpa login via URL /admin/...)
Route::prefix('admin')->name('admin.')->group(function () {
    
    // Rute Settings menggunakan AdminController
    Route::get('settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    
    // Rute LTK (Menggunakan LtkController karena logic CRUD sama, hanya beda view/redirect)
    Route::get('ltk/{id}/pdf', [LtkController::class, 'downloadPDF'])->name('ltk.pdf');
    Route::resource('ltk', LtkController::class);
});