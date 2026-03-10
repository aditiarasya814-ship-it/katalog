<?php
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProdukController::class, 'index'])->name('produk.index');

Route::middleware('auth')->group(function () {
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    Route::post('/produk/{id}/komentar', [ProdukController::class, 'storeKomentar'])->name('komentar.store');
});

require __DIR__.'/auth.php';
