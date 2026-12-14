<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Halaman web admin mengambil & mengubah data lewat REST API.
 * Middleware ini memastikan user yang login di web punya token API
 * (disimpan di session, dipakai JavaScript di halaman sebagai Bearer token).
 */
class EnsureApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $request->session()->has('api_token')) {
            $token = $user->createToken('web-session');
            $request->session()->put('api_token', $token->plainTextToken);
            $request->session()->put('api_token_id', $token->accessToken->id);
        }

        return $next($request);
    }
}
