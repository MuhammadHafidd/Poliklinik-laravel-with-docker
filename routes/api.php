<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\API\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// TEST API (tanpa login)
Route::get('/test', function () {
    return response()->json([
        'status' => true,
        'message' => 'API berjalan'
    ]);
});

// TEST DATABASE CONNECTION
Route::get('/db-check', function () {
    return response()->json([
        'status' => true,
        'message' => 'Database terkoneksi',
        'tables' => DB::select('SHOW TABLES')
    ]);
});

// LOGIN API
Route::post('/login', [AuthController::class, 'login']);

// ROUTE DENGAN AUTH (nanti)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
