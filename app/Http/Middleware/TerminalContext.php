<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TerminalContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $terminalUuid = $request->header('X-Terminal-UUID');
        $storeId = $request->header('X-Store-ID');
        $terminalId = $request->header('X-Terminal-ID');

        if (!$terminalUuid || !$storeId) {
            return response()->json([
                'message' => 'Terminal context missing.',
                'missing' => [
                    'X-Terminal-UUID' => $terminalUuid ? null : 'required',
                    'X-Store-ID' => $storeId ? null : 'required',
                ],
            ], 422);
        }

        $request->attributes->set('terminal_uuid', $terminalUuid);
        $request->attributes->set('store_id', (int) $storeId);
        $request->attributes->set('terminal_id', $terminalId ? (int) $terminalId : null);

        return $next($request);
    }
}
