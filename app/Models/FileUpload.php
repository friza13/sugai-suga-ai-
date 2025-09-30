<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class FileUpload extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'original_name',
        'file_name',
        'file_path',
        'file_type',
        'mime_type',
        'file_size',
        'provider_compatibility',
        'upload_response',
        'status',
    ];

    protected $casts = [
        'upload_response' => 'array',
    ];

    // File types constants
    const TYPE_IMAGE = 'image';
    const TYPE_DOCUMENT = 'document';
    const TYPE_AUDIO = 'audio';
    const TYPE_VIDEO = 'video';

    // Allowed MIME types per provider
    const CHATGPT_SUPPORTED_IMAGES = [
        'image/jpeg',
        'image/png', 
        'image/gif',
        'image/webp'
    ];

    const GEMINI_SUPPORTED_TYPES = [
        'image/jpeg',
        'image/png',
        'image/webp',
        'video/mp4',
        'video/mpeg',
        'video/mov',
        'video/avi',
        'video/x-flv',
        'video/mpg',
        'video/webm',
        'video/wmv',
        'video/3gpp',
        'audio/wav',
        'audio/mp3',
        'audio/aiff',
        'audio/aac',
        'audio/ogg',
        'audio/flac',
        'text/plain',
        'application/pdf'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mendapatkan messages yang menggunakan file ini
     */
    public function getMessages()
    {
        return Message::whereJsonContains('file_attachments', $this->id)->get();
    }

    /**
     * Mendapatkan URL file
     */
    public function getUrl()
    {
        return asset('storage/' . $this->file_path);
    }

    /**
     * Mengecek apakah file kompatibel dengan provider
     */
    public function isCompatibleWith($provider)
    {
        $compatibility = $this->provider_compatibility;
        
        return $compatibility === 'both' || 
               $compatibility === strtolower($provider) ||
               ($compatibility === 'gemini' && strtolower($provider) === 'gemini') ||
               ($compatibility === 'chatgpt' && strtolower($provider) === 'chatgpt');
    }

    /**
     * Mendapatkan ukuran file dalam format human readable
     */
    public function getHumanReadableSize()
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Menentukan jenis file berdasarkan MIME type
     */
    public static function determineFileType($mimeType)
    {
        if (str_starts_with($mimeType, 'image/')) {
            return 'image';
        } elseif (str_starts_with($mimeType, 'video/')) {
            return 'video';
        } elseif (str_starts_with($mimeType, 'audio/')) {
            return 'audio';
        } else {
            return 'document';
        }
    }

    /**
     * Menentukan kompatibilitas provider berdasarkan MIME type
     */
    public static function determineProviderCompatibility($mimeType)
    {
        // MIME types yang didukung Gemini (termasuk Word yang akan dikonversi ke text)
        $geminiSupported = [
            // Images
            'image/png', 'image/jpeg', 'image/webp', 'image/heic', 'image/heif',
            // Documents (Word akan dikonversi ke text otomatis)
            'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'text/plain', 'application/rtf',
            // Spreadsheets
            'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'text/csv', 'text/tab-separated-values',
            // Audio
            'audio/mpeg', 'audio/wav', 'audio/flac', 'audio/aac', 'audio/ogg', 'audio/x-ms-wma',
            // Video
            'video/mp4', 'video/quicktime', 'video/x-msvideo', 'video/x-flv', 'video/mpeg',
            'video/x-ms-wmv', 'video/webm', 'video/3gpp',
            // Presentations
            'application/vnd.openxmlformats-officedocument.presentationml.presentation'
        ];

        // MIME types yang didukung ChatGPT (termasuk Word yang akan dikonversi ke text)
        $chatgptSupported = [
            // Images
            'image/png', 'image/jpeg', 'image/webp', 'image/gif',
            // Documents (Word akan dikonversi ke text otomatis)
            'application/pdf', 'text/plain', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'application/xml', 'application/rtf',
            // Data
            'text/csv', 'application/json'
        ];

        $geminiCompatible = in_array($mimeType, $geminiSupported);
        $chatgptCompatible = in_array($mimeType, $chatgptSupported);

        if ($geminiCompatible && $chatgptCompatible) {
            return 'both';
        } elseif ($geminiCompatible) {
            return 'gemini';
        } elseif ($chatgptCompatible) {
            return 'chatgpt';
        } else {
            return 'none';
        }
    }

    /**
     * Scope untuk file yang kompatibel dengan provider tertentu
     */
    public function scopeCompatibleWith($query, $provider)
    {
        return $query->where(function($q) use ($provider) {
            $q->where('provider_compatibility', 'both')
              ->orWhere('provider_compatibility', strtolower($provider));
        });
    }

    /**
     * Check if file type is supported by provider
     */
    public static function isSupportedByProvider(string $mimeType, string $provider): bool
    {
        return match ($provider) {
            'chatgpt' => in_array($mimeType, self::CHATGPT_SUPPORTED_IMAGES),
            'gemini' => in_array($mimeType, self::GEMINI_SUPPORTED_TYPES),
            'deepseek' => false, // DeepSeek tidak support file upload
            default => false
        };
    }

    /**
     * Get file type from MIME type
     */
    public static function getFileTypeFromMime(string $mimeType): string
    {
        return match (true) {
            str_starts_with($mimeType, 'image/') => self::TYPE_IMAGE,
            str_starts_with($mimeType, 'video/') => self::TYPE_VIDEO,
            str_starts_with($mimeType, 'audio/') => self::TYPE_AUDIO,
            default => self::TYPE_DOCUMENT
        };
    }

    /**
     * Get formatted file size
     */
    public function getFormattedSizeAttribute(): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->file_size;
        $unitIndex = 0;

        while ($size >= 1024 && $unitIndex < count($units) - 1) {
            $size /= 1024;
            $unitIndex++;
        }

        return round($size, 2) . ' ' . $units[$unitIndex];
    }

    /**
     * Get full file path
     */
    public function getFullPathAttribute(): string
    {
        return Storage::path($this->file_path);
    }

    /**
     * Get public URL for images
     */
    public function getPublicUrlAttribute(): ?string
    {
        if ($this->file_type === self::TYPE_IMAGE) {
            return Storage::url($this->file_path);
        }
        return null;
    }

    /**
     * Check if file is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Delete file from storage
     */
    public function deleteFile(): bool
    {
        if (Storage::exists($this->file_path)) {
            return Storage::delete($this->file_path);
        }
        return true;
    }

    /**
     * Scope for active files (not expired)
     */
    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        });
    }

    /**
     * Scope by file type
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('file_type', $type);
    }
}
