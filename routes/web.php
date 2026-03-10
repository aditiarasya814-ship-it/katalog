<?php
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

// Halaman Utama Katalog
Route::get('/', [ProdukController::class, 'index'])->name('produk.index');

Route::middleware('auth')->group(function () {
    // Proses Simpan Produk (POST)
    Route::post('/produk/simpan', [ProdukController::class, 'store'])->name('produk.store');
    
    // Proses Update & Hapus
    Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    
    // Komentar
    Route::post('/produk/{id}/komentar', [ProdukController::class, 'storeKomentar'])->name('komentar.store');
});

require __DIR__.'/auth.php';
