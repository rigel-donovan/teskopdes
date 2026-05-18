<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Semua route di sini diawali dengan prefix /api secara otomatis
| oleh Laravel. Contoh: GET /api/user
*/

Route::get('/ping', function () {
    return response()->json([
        'message' => 'Laravel API is running!',
        'timestamp' => now(),
    ]);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
