<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\DashboardController;
use App\Models\Card;
use Illuminate\Support\Facades\Route;

// Halaman depan (publik)
Route::get('/', function () {
    $featured = Card::whereNotNull('image')->inRandomOrder()->take(4)->get();

    return view('welcome', compact('featured'));
})->name('home');

// Halaman tentang (publik)
Route::view('/about', 'about')->name('about');

// Login & Daftar (hanya untuk tamu / belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});

// Halaman yang wajib login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // CRUD kartu: create, store, edit, update, destroy
    Route::resource('cards', CardController::class)->except(['index', 'show']);
});

// Lihat kartu (publik): index & show
Route::resource('cards', CardController::class)->only(['index', 'show']);
