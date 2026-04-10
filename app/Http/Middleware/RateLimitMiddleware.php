<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiter;

class RateLimitMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $limit
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $limit = '100,1')
    {
        // The rate limiting is handled by Laravel's built-in throttle middleware
        // This middleware is a placeholder for custom rate limiting logic if needed
        return $next($request);
    }
}
