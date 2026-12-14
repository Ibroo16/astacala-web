<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Format respons API yang seragam:
 *   { "success": true, "message": "...", "data": ..., "meta": {...} }
 */
trait ApiResponse
{
    protected function ok(mixed $data = null, string $message = 'Berhasil.', int $status = 200, ?array $meta = null): JsonResponse
    {
        $body = ['success' => true, 'message' => $message, 'data' => $data];
        if ($meta !== null) {
            $body['meta'] = $meta;
        }

        return response()->json($body, $status);
    }

    protected function created(mixed $data = null, string $message = 'Data berhasil dibuat.'): JsonResponse
    {
        return $this->ok($data, $message, 201);
    }

    /** Data berhalaman: isi di "data", info halaman di "meta" */
    protected function paginated(LengthAwarePaginator $page, string $resourceClass, string $message = 'Berhasil.'): JsonResponse
    {
        return $this->ok(
            $resourceClass::collection($page->getCollection())->resolve(),
            $message,
            200,
            [
                'current_page' => $page->currentPage(),
                'last_page'    => $page->lastPage(),
                'per_page'     => $page->perPage(),
                'total'        => $page->total(),
            ]
        );
    }

    /** Ubah resource tunggal menjadi array biasa (tanpa pembungkus "data" bawaan Laravel) */
    protected function item($resource): array
    {
        return $resource->resolve();
    }

    protected function perPage($request, int $default = 15): int
    {
        return min(max((int) $request->query('per_page', $default), 1), 100);
    }
}
