<?php

use App\Http\Controllers\Api\ProdukController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Warung Madura
|--------------------------------------------------------------------------
| Prefix otomatis: /api (dikonfigurasi di bootstrap/app.php)
|--------------------------------------------------------------------------
*/

Route::prefix('products')->group(function () {

    // Lookup barcode ke Open Food Facts (harus di atas /{id} agar tidak bentrok)
    Route::get('/lookup/{barcode}', [ProdukController::class, 'lookup']);

    // CRUD dasar
    Route::get('/',        [ProdukController::class, 'index']);
    Route::get('/{id}',    [ProdukController::class, 'show']);
    Route::post('/',       [ProdukController::class, 'store']);
    Route::delete('/{id}', [ProdukController::class, 'destroy']);

    // Update parsial per field
    Route::put('/{id}/stok',  [ProdukController::class, 'updateStok']);
    Route::put('/{id}/brand', [ProdukController::class, 'updateBrand']);
    Route::put('/{id}/harga', [ProdukController::class, 'updateHarga']);
});
