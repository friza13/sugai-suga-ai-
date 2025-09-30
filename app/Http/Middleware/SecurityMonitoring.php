<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class SecurityMonitoring
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Monitor suspicious patterns
        $this->detectSuspiciousActivity($request);
        
        // Monitor file upload patterns
        if ($request->hasFile('file')) {
            $this->monitorFileUpload($request);
        }
        
        $response = $next($request);
        
        // Log response for security analysis
        $this->logSecurityResponse($request, $response);
        
        return $response;
    }
    
    /**
     * Detect suspicious activity patterns
     */
    private function detectSuspiciousActivity(Request $request)
    {
        $ip = $request->ip();
        $userAgent = $request->header('User-Agent');
        $path = $request->path();
        
        // 1. Check for common attack patterns in URLs
        $suspiciousPatterns = [
            '\.\./', // Directory traversal
            'union.*select', // SQL injection
            '<script', // XSS
            'javascript:', // XSS
            'eval\(', // Code injection
            'base64_decode', // Potential malicious payload
            '/etc/passwd', // File inclusion
            'cmd.exe', // Command injection
            'powershell', // Command injection
        ];
        
        foreach ($suspiciousPatterns as $pattern) {
            if (preg_match("/$pattern/i", $request->fullUrl()) || 
                preg_match("/$pattern/i", $request->getContent())) {
                
                Log::warning('Suspicious activity detected', [
                    'pattern' => $pattern,
                    'ip' => $ip,
                    'user_agent' => substr($userAgent, 0, 200),
                    'url' => $request->fullUrl(),
                    'method' => $request->method(),
                    'user_id' => auth()->id()
                ]);
                
                // Increment suspicious activity counter
                $key = "suspicious_activity:$ip";
                Cache::increment($key, 1);
                Cache::put($key, Cache::get($key, 0), now()->addHours(24));
                
                break;
            }
        }
        
        // 2. Check for unusual user agents
        $suspiciousUserAgents = [
            'sqlmap', 'nmap', 'nikto', 'nessus', 'openvas',
            'metasploit', 'burp', 'owasp', 'w3af', 'acunetix'
        ];
        
        foreach ($suspiciousUserAgents as $suspiciousUA) {
            if (stripos($userAgent, $suspiciousUA) !== false) {
                Log::warning('Suspicious user agent detected', [
                    'user_agent' => $userAgent,
                    'ip' => $ip,
                    'url' => $request->fullUrl(),
                    'user_id' => auth()->id()
                ]);
                break;
            }
        }
        
        // 3. Monitor rapid requests from same IP
        $requestCountKey = "request_count:$ip:" . now()->format('Y-m-d-H-i');
        $currentCount = Cache::increment($requestCountKey, 1);
        Cache::put($requestCountKey, $currentCount, now()->addMinutes(2));
        
        if ($currentCount > 100) { // More than 100 requests per minute
            Log::warning('High request rate detected', [
                'ip' => $ip,
                'count_per_minute' => $currentCount,
                'url' => $request->fullUrl(),
                'user_id' => auth()->id()
            ]);
        }
    }
    
    /**
     * Monitor file upload security
     */
    private function monitorFileUpload(Request $request)
    {
        $ip = $request->ip();
        $file = $request->file('file');
        
        if (!$file) return;
        
        Log::info('File upload security monitoring', [
            'ip' => $ip,
            'user_id' => auth()->id(),
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'extension' => $file->getClientOriginalExtension()
        ]);
        
        // Monitor upload frequency
        $uploadKey = "file_uploads:$ip:" . now()->format('Y-m-d-H');
        $uploadCount = Cache::increment($uploadKey, 1);
        Cache::put($uploadKey, $uploadCount, now()->addHours(2));
        
        if ($uploadCount > 20) { // More than 20 uploads per hour
            Log::warning('High file upload rate detected', [
                'ip' => $ip,
                'uploads_per_hour' => $uploadCount,
                'user_id' => auth()->id()
            ]);
        }
        
        // Check for suspicious file names
        $filename = $file->getClientOriginalName();
        $suspiciousFilePatterns = [
            '\.php\d*$', '\.asp$', '\.aspx$', '\.jsp$', '\.cgi$',
            'shell', 'backdoor', 'webshell', 'c99', 'r57'
        ];
        
        foreach ($suspiciousFilePatterns as $pattern) {
            if (preg_match("/$pattern/i", $filename)) {
                Log::alert('Suspicious file upload attempt', [
                    'filename' => $filename,
                    'pattern' => $pattern,
                    'ip' => $ip,
                    'user_id' => auth()->id(),
                    'mime_type' => $file->getMimeType()
                ]);
                break;
            }
        }
    }
    
    /**
     * Log security-relevant response information
     */
    private function logSecurityResponse(Request $request, Response $response)
    {
        $statusCode = $response->getStatusCode();
        
        // Log failed authentication attempts
        if ($statusCode === 401 || $statusCode === 403) {
            Log::warning('Authentication/Authorization failure', [
                'status_code' => $statusCode,
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'user_agent' => substr($request->header('User-Agent'), 0, 200),
                'user_id' => auth()->id()
            ]);
        }
        
        // Log server errors that might indicate attacks
        if ($statusCode >= 500) {
            Log::error('Server error - potential security incident', [
                'status_code' => $statusCode,
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'user_id' => auth()->id()
            ]);
        }
    }
} 