<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-API-KEY');

        if (!$apiKey || !hash_equals(config('services.hit_form.key'), $apiKey)) {
            return response()->json([
                'message' => 'API Key tidak valid atau tidak ditemukan.'
            ], 401);
        }

        return $next($request);
    }
}