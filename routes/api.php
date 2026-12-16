<?php

use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CardController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\GameSessionController;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\InfoController;
use App\Http\Controllers\Api\MissionController;
use App\Http\Controllers\Api\MissionResultController;
use App\Http\Controllers\Api\OptionsController;
use App\Http\Controllers\Api\ProfileController;
use Illuminate\Support\Facades\Route;

/*
| REST API — semua URL di sini otomatis diawali /api
| Format respons: { "success": true|false, "message": "...", "data": ... }
| Dokumentasi lengkap: API.md
*/

// ---------- Info API (GET /api) ----------
Route::get('/', InfoController::class);
Route::get('/health', HealthController::class);

// ---------- Auth (publik) ----------
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// ---------- Data publik (lihat saja) ----------
Route::get('/options', OptionsController::class);
Route::get('/card-types', [CardController::class, 'types']);
Route::get('/cards', [CardController::class, 'index']);
Route::get('/cards/{card}', [CardController::class, 'show']);
Route::get('/missions', [MissionController::class, 'index']);
Route::get('/missions/{mission}', [MissionController::class, 'show']);

// ---------- Wajib login (Authorization: Bearer <token>) ----------
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', DashboardController::class);
    Route::get('/profile', [ProfileController::class, 'me']);

    // Sesi permainan & hasil misi (dikirim dari aplikasi mobile)
    // ETag: kalau data belum berubah server menjawab 304 (dipakai fitur "pantau langsung" di web)
    Route::get('/sessions', [GameSessionController::class, 'index'])->middleware('cache.headers:private;no_cache;etag');
    Route::post('/sessions', [GameSessionController::class, 'store']);
    Route::get('/sessions/{session}', [GameSessionController::class, 'show'])->middleware('cache.headers:private;no_cache;etag');
    Route::match(['put', 'patch'], '/sessions/{session}', [GameSessionController::class, 'update']);
    Route::post('/sessions/{session}/results', [MissionResultController::class, 'store']);

    // ---------- Khusus admin ----------
    Route::middleware('admin')->group(function () {
        Route::post('/cards', [CardController::class, 'store']);
        Route::match(['put', 'patch'], '/cards/{card}', [CardController::class, 'update']);
        Route::delete('/cards/{card}', [CardController::class, 'destroy']);

        Route::post('/missions', [MissionController::class, 'store']);
        Route::match(['put', 'patch'], '/missions/{mission}', [MissionController::class, 'update']);
        Route::delete('/missions/{mission}', [MissionController::class, 'destroy']);

        Route::delete('/sessions/{session}', [GameSessionController::class, 'destroy']);
        Route::get('/users/{user}/profile', [ProfileController::class, 'show']);
        Route::delete('/results/{result}', [MissionResultController::class, 'destroy']);
        Route::get('/activity', ActivityController::class);
    });
});
