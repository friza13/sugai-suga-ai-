<?php

return [
    /*
    |--------------------------------------------------------------------------
    | File Upload Security Settings
    |--------------------------------------------------------------------------
    |
    | These settings control the security parameters for file uploads
    |
    */
    
    'file_upload' => [
        // Maximum file sizes by category (in bytes)
        'max_sizes' => [
            'image' => 10 * 1024 * 1024,      // 10MB
            'document' => 25 * 1024 * 1024,   // 25MB
            'archive' => 50 * 1024 * 1024,    // 50MB
            'video' => 100 * 1024 * 1024,     // 100MB
            'default' => 20 * 1024 * 1024,    // 20MB
        ],
        
        // Allowed file extensions
        'allowed_extensions' => [
            'images' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'],
            'documents' => ['pdf', 'doc', 'docx', 'txt', 'rtf', 'odt'],
            'spreadsheets' => ['xls', 'xlsx', 'csv', 'ods'],
            'presentations' => ['ppt', 'pptx', 'odp'],
            'code' => ['html', 'htm', 'xml', 'json', 'css', 'js', 'py', 'php', 'java', 'cpp', 'c', 'h'],
            'archives' => ['zip', 'rar', '7z', 'tar', 'gz'],
            'audio_video' => ['mp3', 'wav', 'mp4', 'avi', 'mov'],
        ],
        
        // File patterns that are absolutely forbidden
        'forbidden_patterns' => [
            '\.exe$', '\.bat$', '\.cmd$', '\.com$', '\.scr$', '\.pif$',
            '\.vbs$', '\.vbe$', '\.jse$', '\.wsf$', '\.wsh$',
            '\.msi$', '\.msp$', '\.hta$', '\.cpl$', '\.dll$', '\.ocx$',
            '\.sys$', '\.drv$', '\.reg$', '\.inf$'
        ],
        
        // MIME type validation
        'validate_mime_types' => true,
        'validate_file_signatures' => true,
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Rate Limiting Settings
    |--------------------------------------------------------------------------
    |
    | Configure rate limits for different types of operations
    |
    */
    
    'rate_limits' => [
        'ai_chat' => [
            'requests' => 30,
            'per_minutes' => 1,
        ],
        'file_upload' => [
            'requests' => 10,
            'per_minutes' => 1,
        ],
        'auth_attempts' => [
            'requests' => 5,
            'per_minutes' => 1,
        ],
        'api_general' => [
            'requests' => 60,
            'per_minutes' => 1,
        ],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Security Monitoring Settings
    |--------------------------------------------------------------------------
    |
    | Configure security monitoring and threat detection
    |
    */
    
    'monitoring' => [
        // Enable/disable security monitoring
        'enabled' => env('SECURITY_MONITORING_ENABLED', true),
        
        // Suspicious activity detection
        'suspicious_patterns' => [
            '\.\./',           // Directory traversal
            'union.*select',   // SQL injection
            '<script',         // XSS
            'javascript:',     // XSS
            'eval\(',         // Code injection
            'base64_decode',   // Potential malicious payload
            '/etc/passwd',     // File inclusion
            'cmd\.exe',        // Command injection
            'powershell',      // Command injection
        ],
        
        // Suspicious user agents
        'suspicious_user_agents' => [
            'sqlmap', 'nmap', 'nikto', 'nessus', 'openvas',
            'metasploit', 'burp', 'owasp', 'w3af', 'acunetix'
        ],
        
        // Rate monitoring thresholds
        'thresholds' => [
            'requests_per_minute' => 100,
            'uploads_per_hour' => 20,
            'failed_auth_per_hour' => 10,
        ],
        
        // Log levels for different types of incidents
        'log_levels' => [
            'suspicious_activity' => 'warning',
            'high_request_rate' => 'warning',
            'suspicious_file_upload' => 'alert',
            'authentication_failure' => 'warning',
            'server_error' => 'error',
        ],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | CSRF Protection Settings
    |--------------------------------------------------------------------------
    |
    | Configure CSRF protection behavior
    |
    */
    
    'csrf' => [
        // Log CSRF verification attempts
        'log_verifications' => env('CSRF_LOG_VERIFICATIONS', true),
        
        // Log CSRF exemptions
        'log_exemptions' => env('CSRF_LOG_EXEMPTIONS', true),
        
        // Token lifetime (in minutes)
        'token_lifetime' => 120,
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Response Security Headers
    |--------------------------------------------------------------------------
    |
    | Security headers to add to responses
    |
    */
    
    'headers' => [
        'X-Content-Type-Options' => 'nosniff',
        'X-Frame-Options' => 'DENY',
        'X-XSS-Protection' => '1; mode=block',
        'Referrer-Policy' => 'strict-origin-when-cross-origin',
        'Content-Security-Policy' => "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https:; font-src 'self'; connect-src 'self'",
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Backup and Recovery Settings
    |--------------------------------------------------------------------------
    |
    | Configure backup frequency and retention
    |
    */
    
    'backup' => [
        'auto_backup_enabled' => env('AUTO_BACKUP_ENABLED', false),
        'backup_frequency' => env('BACKUP_FREQUENCY', 'daily'), // daily, weekly, monthly
        'retention_days' => env('BACKUP_RETENTION_DAYS', 30),
        'backup_storage_disk' => env('BACKUP_DISK', 'local'),
    ],
]; 