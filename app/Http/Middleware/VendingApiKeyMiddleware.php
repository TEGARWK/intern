<?php

namespace App\Http\Middleware;

use App\Models\SystemSetting;
use Closure;
use Illuminate\Http\Request;

class VendingApiKeyMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $apiKey = $request->header('X-API-Key');

        if (empty($apiKey)) {
            return response()->json([
                'success' => false,
                'error'   => 'API key is required. Provide it via X-API-Key header.',
            ], 401);
        }

        $storedKey = SystemSetting::where('key', 'vending_api_key')->first()?->value;

        if (empty($storedKey)) {
            return response()->json([
                'success' => false,
                'error'   => 'Vending API key has not been configured by admin.',
            ], 503);
        }

        if (!hash_equals($storedKey, $apiKey)) {
            return response()->json([
                'success' => false,
                'error'   => 'Invalid API key.',
            ], 401);
        }

        return $next($request);
    }
}
