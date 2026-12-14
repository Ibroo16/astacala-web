<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CardController;
use Illuminate\Support\Facades\Route;

/*
| REST API — semua URL di sini otomatis diawali /api
| Contoh: http://127.0.0.1:8000/api/cards
*/

// ---------- Auth (publik) ----------
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// ---------- Kartu (publik: lihat) ----------
Route::get('/card-types', [CardController::class, 'types']);
Route::get('/cards', [CardController::class, 'index']);
Route::get('/cards/{card}', [CardController::class, 'show']);

// ---------- Wajib token (Authorization: Bearer <token>) ----------
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/cards', [CardController::class, 'store']);
    Route::match(['put', 'patch'], '/cards/{card}', [CardController::class, 'update']);
    Route::delete('/cards/{card}', [CardController::class, 'destroy']);
});
