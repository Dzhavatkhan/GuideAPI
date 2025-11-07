<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class ApiKeyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-API-Key') ?? $request->get('api_key');
        $configKey = config('app.api_key');
        
        // Добавьте логирование для отладки
        Log::info('API Key Check:', [
            'received_key' => $apiKey,
            'config_key' => $configKey,
            'headers' => $request->headers->all()
        ]);
        
        if (empty($apiKey)) {
            Log::error('API Key is missing');
            return response()->json(['error' => 'Missing API key'], 401);
        }
        
        if ($apiKey !== $configKey) {
            Log::error('API Key mismatch', [
                'received' => $apiKey,
                'expected' => $configKey
            ]);
            return response()->json([
                'error' => 'Invalid API key',
                'received' => $apiKey,
                'expected' => $configKey
            ], 401);
        }

        return $next($request);
    }
}