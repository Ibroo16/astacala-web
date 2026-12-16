<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PanelController;
use App\Models\Card;
use Illuminate\Support\Facades\Route;

// ---------- Halaman publik ----------
Route::get('/', function () {
    $featured = Card::whereNotNull('image')->inRandomOrder()->take(4)->get();

    return view('welcome', compact('featured'));
})->name('home');

Route::view('/about', 'about')->name('about');
Route::get('/peta', [PageController::class, 'map'])->name('map');
Route::get('/cara-bermain', [PageController::class, 'guide'])->name('guide');
Route::view('/api/docs', 'pages.api-docs')->name('api.docs');
Route::get('/cards', [CardController::class, 'index'])->name('cards.index');
Route::get('/cards/{card}', [CardController::class, 'show'])->name('cards.show');

// ---------- Login & Daftar (hanya untuk tamu) ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});

// ---------- Panel (wajib login) ----------
// Halaman panel hanya "kerangka"; datanya diambil & diubah oleh JavaScript lewat REST API (/api/...).
Route::middleware(['auth', 'api.token'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [PanelController::class, 'dashboard'])->name('dashboard');
    Route::get('/profil', [PanelController::class, 'profile'])->name('profile');

    // Riwayat sesi & hasil permainan dari mobile (admin: semua, pemain: miliknya)
    Route::get('/panel/sessions', [PanelController::class, 'sessions'])->name('panel.sessions');
    Route::get('/panel/sessions/{id}', [PanelController::class, 'sessionShow'])->whereNumber('id')->name('panel.sessions.show');

    // Kelola kartu & misi: khusus admin
    Route::middleware('admin')->prefix('panel')->name('panel.')->group(function () {
        Route::get('/cards', [PanelController::class, 'cards'])->name('cards');
        Route::get('/cards/create', [PanelController::class, 'cardForm'])->name('cards.create');
        Route::get('/cards/{id}/edit', [PanelController::class, 'cardForm'])->whereNumber('id')->name('cards.edit');

        Route::get('/missions', [PanelController::class, 'missions'])->name('missions');
        Route::get('/missions/create', [PanelController::class, 'missionForm'])->name('missions.create');
        Route::get('/missions/{id}/edit', [PanelController::class, 'missionForm'])->whereNumber('id')->name('missions.edit');

        Route::get('/activity', [PanelController::class, 'activity'])->name('activity');
    });
});
