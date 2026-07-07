<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SearchController;

// Public routes (tanpa auth)
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

// Protected routes (dengan auth middleware)
Route::middleware(['auth'])->group(function () {
    // Dashboard
   Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');
 
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
 
    //search
    Route::get('/search', [SearchController::class, 'index'])->name('search');
 
    // Transaksi - CRUD + Custom routes
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    Route::get('/laporan/export/pdf', [LaporanController::class, 'exportPdf'])
    ->name('laporan.export.pdf');

    Route::resource('transaksi', TransaksiController::class);
    Route::put('/transaksi/{id}/kembalikan', [TransaksiController::class, 'kembalikan'])->name('transaksi.kembalikan');
    
    Route::get('/laporan', [LaporanController::class, 'index'])
    ->name('laporan.index');
    
    // Buku
    // Route::get('/buku/export', [BukuController::class, 'export'])
        
    Route::get('/buku/search', [BukuController::class, 'search'])
        ->name('buku.search');

    Route::post('/buku/bulk-delete', [BukuController::class, 'bulkDelete'])
        ->name('buku.bulk-delete');

    Route::get('/buku/kategori/{kategori}', [BukuController::class, 'filterKategori'])
        ->name('buku.kategori');

    Route::resource('buku', BukuController::class);
    
    // Anggota
    Route::get('/anggota/search', [AnggotaController::class, 'search'])
        ->name('anggota.search');

    Route::resource('anggota', AnggotaController::class);

});

// download buku cvs
Route::get('cetakbuku', [App\Http\Controllers\BukuController::class, 'export'])
    ->name('buku.export');

Route::get('exportanggota', [AnggotaController::class, 'export'])
    ->name('anggota.export');

require __DIR__.'/auth.php';