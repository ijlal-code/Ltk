<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LtkController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return redirect()->route('ltk.index');
});

// ROUTE PENCARIAN KLAUSUL (Akses Global)
Route::get('/search-clauses', [LtkController::class, 'searchClauses'])->name('clauses.search');

// ROUTE UNTUK UMUM (Public)
Route::get('ltk/{id}/pdf', [LtkController::class, 'downloadPDF'])->name('ltk.pdf');
Route::resource('ltk', LtkController::class);

// ROUTE KHUSUS ADMIN (Akses tanpa login via URL /admin/...)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    
    Route::get('ltk/{id}/pdf', [LtkController::class, 'downloadPDF'])->name('ltk.pdf');
    Route::resource('ltk', LtkController::class);
});