<?php

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PelangganAuthController;
use App\Http\Controllers\Api\PelangganPesananController;

Route::post('/pelanggan/register', [PelangganAuthController::class, 'register']);
Route::post('/pelanggan/login', [PelangganAuthController::class, 'login']);
Route::get('/pelanggan/menu', function () {
    return response()->json(
        Menu::where('status_menu', 'Aktif')
            ->select('id', 'kode', 'nama', 'kategori', 'harga_jual')
            ->orderBy('nama')
            ->get()
    );
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/pelanggan/logout', [PelangganAuthController::class, 'logout']);
    Route::put('/pelanggan/profile', [PelangganAuthController::class, 'updateProfile']);
    Route::put('/pelanggan/password', [PelangganAuthController::class, 'updatePassword']);
    Route::post('/pelanggan/pesanan', [PelangganPesananController::class, 'store']);
    Route::get('/pelanggan/pesanan', [PelangganPesananController::class, 'index']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
