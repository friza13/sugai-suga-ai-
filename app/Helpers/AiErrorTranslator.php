<?php

namespace App\Helpers;

class AiErrorTranslator
{
    /**
     * Translate API error to user-friendly Indonesian message
     */
    public static function translate(string $provider, int $httpCode, string $responseBody, string $originalError): array
    {
        $provider = strtolower($provider);
        
        // Parse response body to get error details
        $errorData = json_decode($responseBody, true);
        
        switch ($provider) {
            case 'deepseek':
                return self::translateDeepSeekError($httpCode, $errorData, $originalError);
            case 'chatgpt':
            case 'openai':
                return self::translateChatGPTError($httpCode, $errorData, $originalError);
            case 'gemini':
                return self::translateGeminiError($httpCode, $errorData, $originalError);
            default:
                return self::getDefaultError($originalError);
        }
    }
    
    /**
     * Translate DeepSeek errors
     */
    private static function translateDeepSeekError(int $httpCode, ?array $errorData, string $originalError): array
    {
        switch ($httpCode) {
            case 400:
                return [
                    'message' => 'Format permintaan tidak valid. Ada kesalahan dalam struktur data yang dikirim.',
                    'solution' => 'Coba kirim pesan ulang. Jika masalah berlanjut, hubungi admin.',
                    'action' => 'retry'
                ];
                
            case 401:
                return [
                    'message' => 'API key DeepSeek tidak valid atau salah.',
                    'solution' => 'Silakan periksa dan perbarui API key DeepSeek Anda di halaman pengaturan.',
                    'action' => 'check_api_key',
                    'redirect' => route('api-keys.index')
                ];
                
            case 402:
                return [
                    'message' => 'Saldo DeepSeek Anda sudah habis.',
                    'solution' => 'Silakan top up saldo di akun DeepSeek Anda untuk melanjutkan penggunaan.',
                    'action' => 'top_up',
                    'external_link' => 'https://platform.deepseek.com/top_up'
                ];
                
            case 422:
                return [
                    'message' => 'Parameter permintaan tidak valid atau tidak lengkap.',
                    'solution' => 'Coba kirim pesan dengan format yang berbeda atau hubungi admin.',
                    'action' => 'retry'
                ];
                
            case 429:
                return [
                    'message' => 'Anda mengirim permintaan terlalu cepat ke DeepSeek.',
                    'solution' => 'Tunggu sebentar sebelum mengirim pesan berikutnya, atau coba provider AI lain.',
                    'action' => 'wait_and_retry'
                ];
                
            case 500:
                return [
                    'message' => 'Server DeepSeek mengalami masalah internal.',
                    'solution' => 'Tunggu beberapa menit dan coba lagi, atau gunakan provider AI lain sementara.',
                    'action' => 'wait_and_retry'
                ];
                
            case 503:
                return [
                    'message' => 'Server DeepSeek sedang overload karena traffic tinggi.',
                    'solution' => 'Tunggu beberapa menit dan coba lagi, atau gunakan provider AI lain.',
                    'action' => 'wait_and_retry'
                ];
                
            default:
                return self::getDefaultError($originalError);
        }
    }
    
    /**
     * Translate ChatGPT/OpenAI errors
     */
    private static function translateChatGPTError(int $httpCode, ?array $errorData, string $originalError): array
    {
        $errorType = $errorData['error']['type'] ?? '';
        $errorCode = $errorData['error']['code'] ?? '';
        
        switch ($httpCode) {
            case 401:
                if (strpos($originalError, 'Incorrect API key') !== false) {
                    return [
                        'message' => 'API key ChatGPT/OpenAI tidak valid atau salah.',
                        'solution' => 'Silakan periksa dan perbarui API key OpenAI Anda di halaman pengaturan.',
                        'action' => 'check_api_key',
                        'redirect' => route('api-keys.index')
                    ];
                } elseif (strpos($originalError, 'organization') !== false) {
                    return [
                        'message' => 'Akun Anda belum terdaftar dalam organisasi OpenAI.',
                        'solution' => 'Hubungi OpenAI untuk bergabung dengan organisasi atau minta admin organisasi mengundang Anda.',
                        'action' => 'contact_support',
                        'external_link' => 'https://platform.openai.com/account/org-settings'
                    ];
                } else {
                    return [
                        'message' => 'Autentikasi OpenAI gagal.',
                        'solution' => 'Periksa API key Anda atau generate yang baru di dashboard OpenAI.',
                        'action' => 'check_api_key',
                        'redirect' => route('api-keys.index')
                    ];
                }
                
            case 403:
                return [
                    'message' => 'Negara/wilayah Anda tidak didukung oleh OpenAI.',
                    'solution' => 'Gunakan VPN atau coba provider AI lain yang tersedia.',
                    'action' => 'use_vpn_or_switch'
                ];
                
            case 429:
                if ($errorCode === 'insufficient_quota' || strpos($originalError, 'quota') !== false) {
                    return [
                        'message' => 'Quota OpenAI Anda sudah habis atau mencapai limit bulanan.',
                        'solution' => 'Beli kredit tambahan atau tingkatkan plan di dashboard OpenAI Anda.',
                        'action' => 'upgrade_plan',
                        'external_link' => 'https://platform.openai.com/account/billing'
                    ];
                } else {
                    return [
                        'message' => 'Anda mengirim permintaan terlalu cepat ke OpenAI.',
                        'solution' => 'Tunggu sebentar sebelum mengirim pesan berikutnya.',
                        'action' => 'wait_and_retry'
                    ];
                }
                
            case 500:
                return [
                    'message' => 'Server OpenAI mengalami masalah internal.',
                    'solution' => 'Tunggu beberapa menit dan coba lagi. Periksa status OpenAI jika masalah berlanjut.',
                    'action' => 'wait_and_retry',
                    'external_link' => 'https://status.openai.com'
                ];
                
            case 503:
                if (strpos($originalError, 'overloaded') !== false) {
                    return [
                        'message' => 'Server OpenAI sedang overload karena traffic tinggi.',
                        'solution' => 'Tunggu beberapa menit dan coba lagi, atau gunakan model yang lebih ringan.',
                        'action' => 'wait_and_retry'
                    ];
                } else {
                    return [
                        'message' => 'Anda meningkatkan request rate terlalu cepat.',
                        'solution' => 'Kurangi frekuensi permintaan dan tunggu 15 menit sebelum meningkatkan lagi.',
                        'action' => 'slow_down'
                    ];
                }
                
            default:
                return self::getDefaultError($originalError);
        }
    }
    
    /**
     * Translate Gemini errors
     */
    private static function translateGeminiError(int $httpCode, ?array $errorData, string $originalError): array
    {
        $errorCode = $errorData['error']['code'] ?? '';
        $errorStatus = $errorData['error']['status'] ?? '';
        
        switch ($httpCode) {
            case 400:
                if ($errorStatus === 'FAILED_PRECONDITION') {
                    return [
                        'message' => 'Gemini API gratis tidak tersedia di negara Anda.',
                        'solution' => 'Aktifkan billing di Google AI Studio untuk menggunakan layanan berbayar.',
                        'action' => 'enable_billing',
                        'external_link' => 'https://aistudio.google.com/app/billing'
                    ];
                } else {
                    return [
                        'message' => 'Format permintaan tidak valid atau ada kesalahan struktur data.',
                        'solution' => 'Coba kirim pesan ulang dengan format yang berbeda.',
                        'action' => 'retry'
                    ];
                }
                
            case 403:
                return [
                    'message' => 'API key Gemini tidak memiliki permission yang diperlukan.',
                    'solution' => 'Periksa API key Anda dan pastikan memiliki akses yang tepat di Google AI Studio.',
                    'action' => 'check_api_key',
                    'redirect' => route('api-keys.index'),
                    'external_link' => 'https://aistudio.google.com/app/apikey'
                ];
                
            case 404:
                return [
                    'message' => 'Resource yang diminta tidak ditemukan (file gambar/audio/video).',
                    'solution' => 'Periksa file yang Anda upload atau coba upload ulang.',
                    'action' => 'check_files'
                ];
                
            case 429:
                return [
                    'message' => 'Anda mencapai batas rate limit Gemini API.',
                    'solution' => 'Tunggu beberapa menit atau upgrade ke plan berbayar untuk limit yang lebih tinggi.',
                    'action' => 'wait_or_upgrade',
                    'external_link' => 'https://aistudio.google.com/app/billing'
                ];
                
            case 500:
                return [
                    'message' => 'Server Gemini mengalami error internal atau input context terlalu panjang.',
                    'solution' => 'Kurangi panjang pesan Anda atau switch ke model Gemini Flash yang lebih cepat.',
                    'action' => 'reduce_input'
                ];
                
            case 503:
                return [
                    'message' => 'Layanan Gemini sedang overload atau maintenance.',
                    'solution' => 'Switch ke model Gemini Flash atau tunggu beberapa menit dan coba lagi.',
                    'action' => 'switch_model_or_wait'
                ];
                
            case 504:
                return [
                    'message' => 'Timeout: Prompt atau context Anda terlalu panjang untuk diproses.',
                    'solution' => 'Kurangi panjang pesan atau bagi menjadi beberapa pesan yang lebih pendek.',
                    'action' => 'reduce_input'
                ];
                
            default:
                return self::getDefaultError($originalError);
        }
    }
    
    /**
     * Get default error message for unknown errors
     */
    private static function getDefaultError(string $originalError): array
    {
        return [
            'message' => 'Terjadi kesalahan yang tidak dikenal saat menghubungi AI.',
            'solution' => 'Tunggu beberapa menit dan coba lagi, atau gunakan provider AI lain.',
            'action' => 'wait_and_retry',
            'technical_details' => $originalError
        ];
    }
    
    /**
     * Get action button HTML based on action type
     */
    public static function getActionButton(array $errorInfo): string
    {
        $action = $errorInfo['action'] ?? '';
        
        switch ($action) {
            case 'check_api_key':
                if (isset($errorInfo['redirect'])) {
                    return '<a href="' . $errorInfo['redirect'] . '" class="ml-2 px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">Atur API Key</a>';
                }
                break;
                
            case 'top_up':
            case 'upgrade_plan':
            case 'enable_billing':
                if (isset($errorInfo['external_link'])) {
                    return '<a href="' . $errorInfo['external_link'] . '" target="_blank" class="ml-2 px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">Buka Dashboard</a>';
                }
                break;
                
            case 'wait_and_retry':
                return '<button onclick="location.reload()" class="ml-2 px-3 py-1 bg-indigo-600 text-white text-xs rounded hover:bg-indigo-700">Coba Lagi</button>';
                
            case 'use_vpn_or_switch':
                return '<a href="' . route('ai-providers.index') . '" class="ml-2 px-3 py-1 bg-purple-600 text-white text-xs rounded hover:bg-purple-700">Ganti Provider</a>';
        }
        
        return '';
    }
} 