<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DressController;

// 🔥 TAMBAHKAN DI SINI
Route::get('/dresses', function () {
    return 'HALAMAN DRESSES';
});

// route asli kamu
Route::resource('dresses', DressController::class);
