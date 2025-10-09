<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $secretKey = config('app.api_key');

        $providedKey = $request->header('X-API-KEY');

        if (! $providedKey || $providedKey !== $secretKey) {
            return response()->json([
                'message' => 'Unauthorized: Invalid or missing API key.',
            ], 401);
        }

        return $next($request);
    }
}
