<?php

namespace App\Http\Middleware;

use App\Models\IdempotencyKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdempotencyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('Idempotency-Key');
        if (!$key) {
            return $next($request);
        }

        $route = $request->path();
        $hash = hash('sha256', (string) $request->getContent());

        $existing = IdempotencyKey::query()
            ->where('key', $key)
            ->where('route', $route)
            ->first();

        if ($existing && $existing->request_hash === $hash) {
            return response($existing->response_body, $existing->response_code)
                ->header('X-Idempotent-Replay', '1');
        }

        $response = $next($request);

        IdempotencyKey::create([
            'key' => $key,
            'route' => $route,
            'request_hash' => $hash,
            'response_code' => $response->getStatusCode(),
            'response_body' => $response->getContent(),
            'created_at' => now(),
        ]);

        return $response;
    }
}
