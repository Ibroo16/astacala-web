<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\DB;

/**
 * GET /api/health — status layanan untuk monitoring (uptime checker, aplikasi mobile).
 * 200 kalau semua sehat, 503 kalau database tidak bisa dihubungi.
 */
class HealthController extends Controller
{
    public function __invoke()
    {
        $start = microtime(true);
        try {
            DB::select('select 1');
            $db = ['ok' => true, 'latency_ms' => round((microtime(true) - $start) * 1000, 1)];
        } catch (\Throwable $e) {
            $db = ['ok' => false, 'error' => 'Database tidak dapat dihubungi.'];
        }
        $storage = is_writable(storage_path('framework'));
        $healthy = $db['ok'] && $storage;

        return response()->json([
            'success' => $healthy,
            'message' => $healthy ? 'Semua layanan berjalan normal.' : 'Ada layanan yang bermasalah.',
            'data'    => [
                'status'  => $healthy ? 'ok' : 'degraded',
                'checks'  => ['database' => $db, 'storage' => ['ok' => $storage]],
                'app'     => [
                    'name'        => config('app.name'),
                    'version'     => config('app.version', '1.0.0'),
                    'environment' => app()->environment(),
                    'api'         => 'v1',
                    'php'         => PHP_VERSION,
                    'laravel'     => Application::VERSION,
                ],
                'time'    => now()->toIso8601String(),
            ],
        ], $healthy ? 200 : 503)->header('Cache-Control', 'no-store');
    }
}
