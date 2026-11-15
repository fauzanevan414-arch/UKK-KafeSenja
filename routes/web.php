<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('kasir')->name('kasir.')->group(function () {
    Route::view('/', 'kasir.pesanan-buat')->name('pesanan.buat');

    Route::view('/pesanan', 'kasir.pesanan-daftar')->name('pesanan.daftar');

    Route::view('/reset-password', 'kasir.reset-password')->name('reset-password');
});
