<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = config('services.one_c.api_key');
        $actual = $request->header('X-API-Key') ?? $request->bearerToken();

        if (! $expected || ! hash_equals((string) $expected, (string) $actual)) {
            return response()->json([
                'success' => false,
                'message' => 'Неверный API-ключ интеграции.',
            ], 401);
        }

        return $next($request);
    }
}
