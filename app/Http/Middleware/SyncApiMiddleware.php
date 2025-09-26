<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class SyncApiMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Log API access
        $this->logApiAccess($request);

        // Check API token validity
        if (!$this->validateApiToken($request)) {
            return response()->json([
                'success' => false,
                'error' => 'Invalid or missing API token',
                'code' => 'INVALID_TOKEN'
            ], 401);
        }

        // Check rate limiting
        $rateLimitKey = $this->getRateLimitKey($request);
        if (RateLimiter::tooManyAttempts($rateLimitKey, 60)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);

            return response()->json([
                'success' => false,
                'error' => 'Rate limit exceeded. Please try again later.',
                'retry_after' => $seconds,
                'code' => 'RATE_LIMIT_EXCEEDED'
            ], 429);
        }

        // Increment rate limiter
        RateLimiter::hit($rateLimitKey, 60);

        // Add custom headers
        $response = $next($request);

        $response->headers->set('X-Sync-API-Version', '1.0');
        $response->headers->set('X-Sync-Timestamp', now()->toISOString());

        return $response;
    }

    /**
     * Log API access
     */
    protected function logApiAccess(Request $request)
    {
        Log::info('Sync API access', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'timestamp' => now()
        ]);
    }

    /**
     * Validate API token
     */
    protected function validateApiToken(Request $request)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return false;
        }

        // Check if token matches configured sync token
        $validToken = config('sync.api_token');

        if (!$validToken) {
            Log::error('Sync API token not configured');
            return false;
        }

        return hash_equals($validToken, $token);
    }

    /**
     * Get rate limit key
     */
    protected function getRateLimitKey(Request $request)
    {
        $ip = $request->ip();
        $user = $request->user();
        $userId = $user ? $user->id : 'anonymous';

        return "sync_api:{$ip}:{$userId}";
    }
}
