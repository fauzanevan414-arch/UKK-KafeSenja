<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PelangganAuthController;

Route::post('/pelanggan/login', [PelangganAuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/pelanggan/logout', [PelangganAuthController::class, 'logout']);
    Route::put('/pelanggan/profile', [PelangganAuthController::class, 'updateProfile']);
    Route::put('/pelanggan/password', [PelangganAuthController::class, 'updatePassword']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
