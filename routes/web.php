<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KasirController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/', [KasirController::class, 'buatPesanan'])
        ->name('pesanan.buat');

    Route::view('/pesanan', 'kasir.pesanan-daftar')->name('pesanan.daftar');

    Route::view('/reset-password', 'kasir.reset-password')->name('reset-password');
});
