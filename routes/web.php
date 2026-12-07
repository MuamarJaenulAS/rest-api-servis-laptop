<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'REST API Sistem Servis Laptop aktif',
        'endpoints' => [
            'GET /api/pelanggan',
            'GET /api/perangkat',
            'GET /api/servis',
        ],
    ]);
});