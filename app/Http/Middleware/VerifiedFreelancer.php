<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifiedFreelancer
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->role !== 'freelancer') {
            return response()->json([
                'message' => 'Only freelancers are allowed.'
            ], 403);
        }

        if (!$user->freelancerProfile || !$user->freelancerProfile->is_verified) {
            return response()->json([
                'message' => 'Freelancer not verified.'
            ], 403);
        }

        return $next($request);
    }
}