<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PembayaranController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::apiResource('pelanggan', PelangganController::class);
Route::apiResource('pemesanan', PemesananController::class);
Route::apiResource('pembayaran', PembayaranController::class);
