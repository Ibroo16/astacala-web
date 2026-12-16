<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Versi API: /api/v1/... sama dengan /api/... (alamat lama tetap jalan untuk APK yang sudah terpasang)
            Route::middleware('api')->prefix('api/v1')->group(base_path('routes/api.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin'     => \App\Http\Middleware\EnsureUserIsAdmin::class,
            'api.token' => \App\Http\Middleware\EnsureApiToken::class,
        ]);
        $middleware->web(append: [\App\Http\Middleware\SecurityHeaders::class]);
        $middleware->api(append: [\App\Http\Middleware\SecurityHeaders::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Semua error di /api/* dikembalikan sebagai JSON seragam:
        // { "success": false, "message": "...", "errors": {...} }
        $exceptions->render(function (Throwable $e, Request $request) {
            if (! $request->is('api/*')) {
                return null; // halaman web: pakai tampilan error bawaan
            }

            if ($e instanceof ValidationException) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data yang dikirim tidak valid.',
                    'errors'  => $e->errors(),
                ], 422);
            }

            if ($e instanceof AuthenticationException) {
                return response()->json([
                    'success' => false,
                    'message' => 'Belum login atau token tidak valid.',
                ], 401);
            }

            if ($e instanceof HttpExceptionInterface) {
                $status = $e->getStatusCode();
                $default = [
                    403 => 'Akses ditolak.',
                    404 => 'Data tidak ditemukan.',
                    405 => 'Method tidak diizinkan untuk URL ini.',
                    429 => 'Terlalu banyak percobaan. Coba lagi sebentar lagi.',
                ][$status] ?? 'Terjadi kesalahan.';
                $message = $e->getMessage();
                // pesan teknis bawaan (bahasa Inggris / berisi nama class) diganti pesan umum
                if ($message === '' || str_contains($message, '\\') || str_starts_with($message, 'The route')
                    || in_array($message, ['Not Found', 'Not found.', 'Too Many Attempts.', 'This action is unauthorized.'], true)) {
                    $message = $default;
                }

                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], $status, $e->getHeaders());
            }

            return response()->json([
                'success' => false,
                'message' => config('app.debug') ? $e->getMessage() : 'Terjadi kesalahan di server.',
            ], 500);
        });
    })->create();
