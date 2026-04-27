<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        Log::info('API Request', [
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'user_id' => optional($request->user())->id,
            'payload' => $request->all()
        ]);

        return $next($request);
    }
}