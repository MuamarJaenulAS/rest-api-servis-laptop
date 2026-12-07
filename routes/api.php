<?php

use App\Http\Controllers\Api\PelangganController;
use App\Http\Controllers\Api\PerangkatController;
use App\Http\Controllers\Api\ServisController;
use Illuminate\Support\Facades\Route;

Route::apiResource('pelanggan', PelangganController::class);
Route::apiResource('perangkat', PerangkatController::class);
Route::apiResource('servis', ServisController::class);