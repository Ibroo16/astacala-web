<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Hanya admin yang boleh lewat. API -> 403 JSON, web -> halaman 403. */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->is_admin) {
            abort(403, 'Hanya admin yang boleh melakukan ini.');
        }

        return $next($request);
    }
}
