<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // API endpoints might be excluded if using Sanctum/Passport
        // 'api/*',
        
        // Webhook endpoints (jika ada)
        // 'webhooks/*',
    ];
    
    /**
     * Determine if the request should be excluded from CSRF verification.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function shouldExcludeRequest($request)
    {
        // Log CSRF exemption attempts untuk security monitoring
        if (parent::shouldExcludeRequest($request)) {
            \Log::info('CSRF check bypassed for request', [
                'url' => $request->url(),
                'method' => $request->method(),
                'ip' => $request->ip(),
                'user_agent' => substr($request->header('User-Agent'), 0, 100)
            ]);
            return true;
        }
        
        return false;
    }
    
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     *
     * @throws \Illuminate\Session\TokenMismatchException
     */
    public function handle($request, \Closure $next)
    {
        // Enhanced CSRF logging untuk security monitoring
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            \Log::info('CSRF verification request', [
                'url' => $request->url(),
                'method' => $request->method(),
                'has_token' => $request->has('_token'),
                'has_header_token' => $request->header('X-CSRF-TOKEN') !== null,
                'user_id' => auth()->id(),
                'ip' => $request->ip()
            ]);
        }
        
        return parent::handle($request, $next);
    }
} 