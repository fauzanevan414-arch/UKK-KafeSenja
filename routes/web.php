
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\KasirAuthController;
use App\Http\Controllers\GantiPasswordController;
use App\Http\Middleware\KasirMiddleware;

Route::get('/', function () {
    return view('welcome');
});

// LOGIN KASIR
Route::get('/kasir/login', [KasirAuthController::class, 'login'])
    ->name('kasir.login');

Route::post('/kasir/login', [KasirAuthController::class, 'authenticate'])
    ->name('kasir.login.proses');

// HALAMAN KASIR (WAJIB LOGIN)
Route::prefix('kasir')
    ->name('kasir.')
    ->middleware(KasirMiddleware::class)
    ->group(function () {

        // LOGOUT
        Route::post('/logout', [KasirAuthController::class, 'logout'])
            ->name('logout');

        // GANTI PASSWORD KASIR
        Route::get('/ganti-password', [GantiPasswordController::class, 'kasir'])
            ->name('ganti-password');

        Route::post('/ganti-password', [GantiPasswordController::class, 'update'])
            ->name('ganti-password.update');

        // BUAT PESANAN
        Route::get('/', [KasirController::class, 'buatPesanan'])
            ->name('pesanan.buat');

        Route::post('/tambah-menu/{id}', [KasirController::class, 'tambahMenu'])
            ->name('menu.tambah');

        Route::post('/ubah-jumlah/{id}', [KasirController::class, 'ubahJumlah'])
            ->name('menu.ubah-jumlah');

        Route::delete('/hapus-menu/{id}', [KasirController::class, 'hapusMenu'])
            ->name('menu.hapus');

        Route::post('/proses-pesanan', [KasirController::class, 'prosesPesanan'])
            ->name('pesanan.proses');

        // DAFTAR PESANAN
        Route::get('/pesanan', [KasirController::class, 'daftarPesanan'])
            ->name('pesanan.daftar');

        Route::get('/pesanan/{id}', [KasirController::class, 'detailPesanan'])
            ->name('pesanan.detail');

        Route::post('/pesanan/{id}/status', [KasirController::class, 'ubahStatusPesanan'])
            ->name('pesanan.status');

        // RESET PASSWORD LAMA
        Route::get('/reset-password', function () {
            return view('kasir.reset-password');
        })->name('reset-password');

        Route::post('/reset-password', [KasirController::class, 'resetPasswordPelanggan'])
            ->name('reset-password.proses');
    });
