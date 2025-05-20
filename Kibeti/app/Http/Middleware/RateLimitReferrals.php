<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class RateLimitReferrals
{
    public function handle(Request $request, Closure $next)
    {
        $key = 'referral-signup:' . $request->ip();
        
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json([
                'error' => 'Too many signup attempts. Please try again later.'
            ], 429);
        }

        RateLimiter::hit($key, 3600); // 5 attempts per hour

        return $next($request);
    }
}