<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Message;
use App\Helpers\AiErrorTranslator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MessageController extends Controller
{
    /**
     * Menyimpan pesan baru dan mendapatkan respon dari AI
     */
    public function store(Request $request, Chat $chat)
    {
        try {
            Log::info('Message store method called', [
                'chat_id' => $chat->id,
                'user_id' => Auth::id(),
                'request_data' => $request->all()
            ]);

            // Authorization check
            if ($chat->user_id !== Auth::id()) {
                Log::warning('Unauthorized chat access attempt', [
                    'chat_user_id' => $chat->user_id,
                    'auth_user_id' => Auth::id()
                ]);
                abort(403, 'Unauthorized action.');
            }
            
            $request->validate([
                'content' => 'required_without:file_ids|string',
                'file_ids' => 'nullable|array',
                'file_ids.*' => 'exists:file_uploads,id'
            ]);
            
            // Safety check: Filter out problematic Word files untuk Gemini
            $filteredFileIds = [];
            if ($request->file_ids) {
                $provider = $chat->aiProvider;
                foreach ($request->file_ids as $fileId) {
                    $file = \App\Models\FileUpload::find($fileId);
                    if ($file) {
                        // Skip Word files untuk Gemini jika tidak ada text extraction
                        if (strtolower($provider->name) === 'gemini' && 
                            $file->mime_type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document') {
                            
                            $uploadResponse = $file->upload_response ?? [];
                            $hasTextExtraction = isset($uploadResponse['gemini']['type']) && 
                                               $uploadResponse['gemini']['type'] === 'text_extraction';
                            
                            if (!$hasTextExtraction) {
                                Log::warning('Skipping problematic Word file for Gemini chat', [
                                    'file_id' => $fileId,
                                    'file_name' => $file->original_name
                                ]);
                                continue;
                            }
                        }
                        $filteredFileIds[] = $fileId;
                    }
                }
            }
            
            // Simpan pesan pengguna
            $userMessage = Message::create([
                'chat_id' => $chat->id,
                'content' => $request->content ?? '',
                'role' => 'user',
            ]);
            
            // Attach files to message if any (gunakan filtered file IDs)
            if (!empty($filteredFileIds)) {
                $userMessage->update([
                    'file_attachments' => $filteredFileIds,
                    'has_files' => true
                ]);
                Log::info('Attached filtered files to message', ['file_count' => count($filteredFileIds)]);
            }
            
            Log::info('User message saved', ['message_id' => $userMessage->id]);
            
            // Dapatkan provider AI
            $provider = $chat->aiProvider;
            $user = Auth::user();
            $apiKeyField = strtolower($provider->name) . '_api_key';
            $apiKey = $user->{$apiKeyField};
            
            Log::info('Provider and API key check', [
                'provider' => $provider->name,
                'api_key_field' => $apiKeyField,
                'has_api_key' => !empty($apiKey)
            ]);
            
            if (!$apiKey) {
                Log::warning('No API key found for provider', ['provider' => $provider->name]);
                return response()->json([
                    'error' => 'API key untuk ' . $provider->name . ' belum diatur'
                ], 400);
            }
            
            try {
                // Dapatkan riwayat pesan untuk konteks
                $messageHistory = $chat->messages()
                    ->orderBy('created_at', 'asc')
                    ->get()
                    ->map(function($message) use ($provider) {
                        $messageData = [
                            'role' => $message->role, 
                            'content' => $message->content
                        ];
                        
                        // Tambahkan file attachments jika ada
                        if ($message->hasAttachments()) {
                            $messageData['attachments'] = $this->prepareAttachmentsForProvider($message->getFileUploads(), $provider->name);
                        }
                        
                        return $messageData;
                    })
                    ->toArray();
                
                Log::info('Message history prepared', ['message_count' => count($messageHistory)]);
                
                // Persiapkan payload sesuai dengan provider
                $response = null;
                
                switch(strtolower($provider->name)) {
                    case 'deepseek':
                        $response = $this->callDeepSeek($apiKey, $messageHistory, $provider->api_url);
                        break;
                    case 'chatgpt':
                        $response = $this->callChatGPT($apiKey, $messageHistory, $provider->api_url);
                        break;
                    case 'gemini':
                        $response = $this->callGemini($apiKey, $messageHistory, $provider->api_url);
                        break;
                    default:
                        throw new \Exception('Provider AI tidak didukung');
                }
                
                Log::info('AI response received', ['response_length' => strlen($response)]);
                
                // Perbarui judul chat jika ini adalah pesan pertama
                if ($chat->messages()->count() <= 2) {
                    // Buat judul singkat dari konten pesan pengguna
                    $title = substr($request->content, 0, 30) . (strlen($request->content) > 30 ? '...' : '');
                    if (empty($title) && $request->file_ids) {
                        $title = 'Analisis File';
                    }
                    $chat->update(['title' => $title]);
                }
                
                // Simpan respon AI
                $aiMessage = Message::create([
                    'chat_id' => $chat->id,
                    'content' => $response,
                    'role' => 'assistant',
                ]);
                
                Log::info('AI message saved', ['message_id' => $aiMessage->id]);
                
                return response()->json([
                    'message' => $aiMessage,
                    'status' => 'success'
                ]);
                
            } catch (\Exception $e) {
                Log::error('AI API Error: ' . $e->getMessage(), [
                    'provider' => $provider->name,
                    'trace' => $e->getTraceAsString()
                ]);
                
                // Try to parse if this is a translated error or raw error
                $errorMessage = $e->getMessage();
                
                // If error message is still technical, try to translate it
                if (strpos($errorMessage, 'HTTP ') !== false || strpos($errorMessage, 'Error terakhir:') !== false) {
                    // Extract HTTP code and response if possible
                    preg_match('/HTTP (\d+)/', $errorMessage, $matches);
                    $httpCode = isset($matches[1]) ? (int)$matches[1] : 0;
                    
                    $errorInfo = AiErrorTranslator::translate($provider->name, $httpCode, $errorMessage, $errorMessage);
                    $finalMessage = $errorInfo['message'] . ' ' . $errorInfo['solution'];
                } else {
                    // Already translated or custom error
                    $finalMessage = $errorMessage;
                }
                
                // Simpan pesan error sebagai respons
                $errorMessage = Message::create([
                    'chat_id' => $chat->id,
                    'content' => 'Maaf, terjadi kesalahan: ' . $finalMessage,
                    'role' => 'assistant',
                ]);
                
                return response()->json([
                    'message' => $errorMessage,
                    'status' => 'error'
                ]);
            }
            
        } catch (\Exception $e) {
            Log::error('General error in message store', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Memanggil API DeepSeek
     */
    private function callDeepSeek($apiKey, $messages, $apiUrl)
    {
        $provider = request()->route('chat')->aiProvider;
        $availableModels = $provider->getAvailableModels();
        $user = Auth::user();
        
        // Urutkan model berdasarkan preferensi user
        $preferredModel = $user->preferred_models[strtolower($provider->name)] ?? $provider->getDefaultModel();
        $orderedModels = array_unique(array_merge([$preferredModel], $availableModels));
        
        $lastError = null;
        $lastHttpCode = 0;
        
        // Tambahkan system message untuk bahasa Indonesia
        $systemMessage = [
            'role' => 'system',
            'content' => 'Anda adalah AI assistant yang sangat membantu. Selalu gunakan bahasa Indonesia yang baik dan benar dalam semua respons Anda. Berikan jawaban yang informatif, akurat, dan mudah dipahami.'
        ];
        
        // Gabungkan system message dengan user messages
        $allMessages = array_merge([$systemMessage], $messages);
        
        // Coba setiap model yang tersedia
        foreach ($orderedModels as $model) {
            try {
                $config = $provider->getModelConfig($model);
                
                $payload = [
                    'model' => $model,
                    'messages' => $allMessages,
                    'temperature' => $config['temperature'] ?? 0.7,
                    'stream' => false
                ];
                
                if (isset($config['max_tokens'])) {
                    $payload['max_tokens'] = $config['max_tokens'];
                }
                if (isset($config['top_p'])) {
                    $payload['top_p'] = $config['top_p'];
                }
                
                Log::info("Trying DeepSeek model: {$model}");
                
                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $apiKey,
                ])->post($apiUrl, $payload);
                
                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data['choices'][0]['message']['content'])) {
                        Log::info("DeepSeek model {$model} successful");
                        return $data['choices'][0]['message']['content'];
                    }
                }
                
                $lastError = "HTTP {$response->status()}: " . $response->body();
                $lastHttpCode = $response->status();
                Log::warning("HTTP error for DeepSeek model {$model}: " . $lastError);
                
            } catch (\Exception $e) {
                $lastError = $e->getMessage();
                Log::warning("Exception for DeepSeek model {$model}: " . $lastError);
                continue;
            }
        }
        
        // Translate error using AiErrorTranslator
        $errorInfo = AiErrorTranslator::translate('deepseek', $lastHttpCode, $lastError ?? '', $lastError ?? 'Semua model DeepSeek gagal');
        throw new \Exception($errorInfo['message'] . ' ' . $errorInfo['solution']);
    }
    
    /**
     * Memanggil API ChatGPT (OpenAI)
     */
    private function callChatGPT($apiKey, $messages, $apiUrl)
    {
        $provider = request()->route('chat')->aiProvider;
        $availableModels = $provider->getAvailableModels();
        $user = Auth::user();
        
        // Urutkan model berdasarkan preferensi user
        $preferredModel = $user->preferred_models[strtolower($provider->name)] ?? $provider->getDefaultModel();
        $orderedModels = array_unique(array_merge([$preferredModel], $availableModels));
        
        $lastError = null;
        $lastHttpCode = 0;
        
        // Konversi messages untuk ChatGPT format
        $chatGptMessages = [];
        
        // Tambahkan system message untuk bahasa Indonesia
        $chatGptMessages[] = [
            'role' => 'system',
            'content' => 'Anda adalah AI assistant yang sangat membantu. Selalu gunakan bahasa Indonesia yang baik dan benar dalam semua respons Anda. Berikan jawaban yang informatif, akurat, dan mudah dipahami.'
        ];
        
        foreach ($messages as $message) {
            $content = [];
            
            // Tambahkan text content
            if (!empty($message['content'])) {
                $content[] = ['type' => 'text', 'text' => $message['content']];
            }
            
            // Tambahkan file attachments untuk ChatGPT
            if (isset($message['attachments'])) {
                foreach ($message['attachments'] as $attachment) {
                    if ($attachment['type'] === 'image_url') {
                        $content[] = $attachment;
                    } elseif ($attachment['type'] === 'text') {
                        $content[] = ['type' => 'text', 'text' => "File Content: " . $attachment['text']];
                    }
                }
            }
            
            if (!empty($content)) {
                $chatGptMessages[] = [
                    'role' => $message['role'],
                    'content' => count($content) === 1 && $content[0]['type'] === 'text' 
                        ? $content[0]['text'] 
                        : $content
                ];
            }
        }
        
        // Coba setiap model yang tersedia
        foreach ($orderedModels as $model) {
            try {
                $config = $provider->getModelConfig($model);
                
                $payload = [
                    'model' => $model,
                    'messages' => $chatGptMessages,
                    'temperature' => $config['temperature'] ?? 0.7,
                ];
                
                if (isset($config['max_tokens'])) {
                    $payload['max_tokens'] = $config['max_tokens'];
                }
                if (isset($config['top_p'])) {
                    $payload['top_p'] = $config['top_p'];
                }
                
                Log::info("Trying ChatGPT model: {$model}");
                
                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $apiKey,
                ])->post($apiUrl, $payload);
                
                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data['choices'][0]['message']['content'])) {
                        Log::info("ChatGPT model {$model} successful");
                        return $data['choices'][0]['message']['content'];
                    }
                }
                
                $lastError = "HTTP {$response->status()}: " . $response->body();
                $lastHttpCode = $response->status();
                Log::warning("HTTP error for ChatGPT model {$model}: " . $lastError);
                
            } catch (\Exception $e) {
                $lastError = $e->getMessage();
                Log::warning("Exception for ChatGPT model {$model}: " . $lastError);
                continue;
            }
        }
        
        // Translate error using AiErrorTranslator
        $errorInfo = AiErrorTranslator::translate('chatgpt', $lastHttpCode, $lastError ?? '', $lastError ?? 'Semua model ChatGPT gagal');
        throw new \Exception($errorInfo['message'] . ' ' . $errorInfo['solution']);
    }
    
    /**
     * Memanggil API Gemini (Google)
     */
    private function callGemini($apiKey, $messages, $apiUrl)
    {
        // Konversi format pesan untuk Gemini
        $contents = [];
        
        // Tambahkan system prompt untuk bahasa Indonesia di awal
        $contents[] = [
            'role' => 'user',
            'parts' => [
                ['text' => 'Anda adalah AI assistant yang membantu dalam bahasa Indonesia. Selalu jawab dalam bahasa Indonesia yang baik dan benar. Jangan gunakan bahasa lain kecuali diminta secara eksplisit.']
            ]
        ];

        $contents[] = [
            'role' => 'model',
            'parts' => [
                ['text' => 'Baik, saya akan membantu Anda dalam bahasa Indonesia. Silakan tanyakan apa yang ingin Anda ketahui.']
            ]
        ];
        
        foreach ($messages as $message) {
            $role = $message['role'] === 'assistant' ? 'model' : 'user';
            $parts = [];
            
            // Tambahkan text content
            if (!empty($message['content'])) {
                $parts[] = ['text' => $message['content']];
            }
            
            // Tambahkan file attachments untuk Gemini
            if (isset($message['attachments'])) {
                foreach ($message['attachments'] as $attachment) {
                    if ($attachment['type'] === 'inline_data') {
                        // Format sesuai dengan Gemini API structure
                        $parts[] = [
                            'inlineData' => [
                                'mimeType' => $attachment['mime_type'],
                                'data' => $attachment['data']
                            ]
                        ];
                    } elseif ($attachment['type'] === 'file') {
                        $parts[] = [
                            'fileData' => [
                                'mimeType' => $attachment['mime_type'],
                                'fileUri' => $attachment['file_uri']
                            ]
                        ];
                    } elseif ($attachment['type'] === 'text') {
                        $parts[] = ['text' => $attachment['text']];
                    }
                }
            }
            
            if (!empty($parts)) {
                $contents[] = [
                    'role' => $role,
                    'parts' => $parts
                ];
            }
        }
        
        $provider = request()->route('chat')->aiProvider;
        $availableModels = $provider->getAvailableModels();
        $user = Auth::user();
        
        // Urutkan model berdasarkan preferensi user
        $preferredModel = $user->preferred_models[strtolower($provider->name)] ?? $provider->getDefaultModel();
        $orderedModels = array_unique(array_merge([$preferredModel], $availableModels));
        
        $lastError = null;
        $lastHttpCode = 0;
        
        // Coba setiap model yang tersedia
        foreach ($orderedModels as $model) {
            try {
                $config = $provider->getModelConfig($model);
                
                // Map model name untuk Gemini API format yang benar
                $apiModelName = $model;
                if ($model === 'gemini-2.5-pro-preview') {
                    $apiModelName = 'gemini-2.5-pro-preview-05-06';
                } elseif ($model === 'gemini-2.5-flash-preview') {
                    $apiModelName = 'gemini-2.5-flash-preview-05-20';
                }
                
                $payload = [
                    'contents' => $contents,
                    'generationConfig' => [
                        'temperature' => $config['temperature'] ?? 0.7,
                    ],
                    'systemInstruction' => [
                        'parts' => [
                            ['text' => 'Anda adalah AI assistant yang sangat membantu. Selalu gunakan bahasa Indonesia yang baik dan benar dalam semua respons Anda. Berikan jawaban yang informatif, akurat, dan mudah dipahami.']
                        ]
                    ]
                ];
                
                if (isset($config['max_tokens'])) {
                    $payload['generationConfig']['maxOutputTokens'] = $config['max_tokens'];
                }
                if (isset($config['top_p'])) {
                    $payload['generationConfig']['topP'] = $config['top_p'];
                }
                if (isset($config['top_k'])) {
                    $payload['generationConfig']['topK'] = $config['top_k'];
                }
                
                Log::info("Trying Gemini model: {$model}", ['payload_summary' => [
                    'contents_count' => count($payload['contents']),
                    'has_system_instruction' => isset($payload['systemInstruction']),
                    'temperature' => $payload['generationConfig']['temperature']
                ]]);
                
                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                ])->post($apiUrl . "/models/{$apiModelName}:generateContent?key={$apiKey}", $payload);
                
                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                        $responseText = $data['candidates'][0]['content']['parts'][0]['text'];
                        Log::info("Gemini model {$model} successful", ['response_preview' => substr($responseText, 0, 100)]);
                        return $responseText;
                    }
                }
                
                $lastError = "HTTP {$response->status()}: " . $response->body();
                $lastHttpCode = $response->status();
                Log::warning("HTTP error for Gemini model {$model}: " . $lastError);
                
            } catch (\Exception $e) {
                $lastError = $e->getMessage();
                Log::warning("Exception for Gemini model {$model}: " . $lastError);
                continue;
            }
        }
        
        // Translate error using AiErrorTranslator
        $errorInfo = AiErrorTranslator::translate('gemini', $lastHttpCode, $lastError ?? '', $lastError ?? 'Semua model Gemini gagal');
        throw new \Exception($errorInfo['message'] . ' ' . $errorInfo['solution']);
    }

    /**
     * Mempersiapkan attachments untuk provider tertentu
     */
    private function prepareAttachmentsForProvider($fileUploads, $providerName)
    {
        $attachments = [];
        
        foreach ($fileUploads as $file) {
            if (!$file->isCompatibleWith($providerName)) {
                Log::info('File not compatible with provider', [
                    'file' => $file->original_name,
                    'provider' => $providerName
                ]);
                continue;
            }
            
            $uploadResponse = $file->upload_response;
            
            if (strtolower($providerName) === 'gemini' && isset($uploadResponse['gemini'])) {
                $geminiResponse = $uploadResponse['gemini'];
                
                // Handle extracted text dari file Word
                if (isset($geminiResponse['type']) && $geminiResponse['type'] === 'text_extraction') {
                    $attachments[] = [
                        'type' => 'text',
                        'text' => "Isi dari file {$file->original_name}:\n\n" . $geminiResponse['extracted_text']
                    ];
                    Log::info('Added text extraction attachment for Gemini', ['file' => $file->original_name]);
                }
                // Handle text content dari file text biasa
                elseif (isset($geminiResponse['type']) && $geminiResponse['type'] === 'text_content') {
                    $attachments[] = [
                        'type' => 'text',
                        'text' => "Isi dari file {$file->original_name}:\n\n" . $geminiResponse['content']
                    ];
                    Log::info('Added text content attachment for Gemini', ['file' => $file->original_name]);
                }
                // Handle inline data (gambar, PDF, dll) - TAPI SKIP WORD FILES
                elseif (isset($geminiResponse['type']) && $geminiResponse['type'] === 'inline_data') {
                    // SAFETY CHECK: Jangan kirim Word file dalam format binary ke Gemini!
                    if ($file->mime_type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document') {
                        Log::warning('Skipping Word file binary attachment for Gemini (not supported)', [
                            'file' => $file->original_name,
                            'mime_type' => $file->mime_type
                        ]);
                        continue;
                    }
                    
                    $attachments[] = [
                        'type' => 'inline_data',
                        'mime_type' => $geminiResponse['mime_type'],
                        'data' => $geminiResponse['data']
                    ];
                    Log::info('Added inline data attachment for Gemini', ['file' => $file->original_name]);
                }
                // Handle file yang di-upload langsung ke Gemini Files API (fallback) - SKIP WORD FILES
                elseif (isset($geminiResponse['file']['uri'])) {
                    // SAFETY CHECK: Jangan kirim Word file dalam format binary ke Gemini!
                    if ($file->mime_type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document') {
                        Log::warning('Skipping Word file URI attachment for Gemini (not supported)', [
                            'file' => $file->original_name,
                            'mime_type' => $file->mime_type
                        ]);
                        continue;
                    }
                    
                    $attachments[] = [
                        'type' => 'file',
                        'file_uri' => $geminiResponse['file']['uri'],
                        'mime_type' => $file->mime_type
                    ];
                    Log::info('Added file URI attachment for Gemini', ['file' => $file->original_name]);
                }
                else {
                    Log::warning('Unknown Gemini response format', [
                        'file' => $file->original_name,
                        'response_keys' => array_keys($geminiResponse)
                    ]);
                }
            } elseif (strtolower($providerName) === 'chatgpt' && isset($uploadResponse['chatgpt'])) {
                if ($uploadResponse['chatgpt']['type'] === 'base64') {
                    $attachments[] = [
                        'type' => 'image_url',
                        'image_url' => [
                            'url' => 'data:' . $file->mime_type . ';base64,' . $uploadResponse['chatgpt']['content']
                        ]
                    ];
                    Log::info('Added image attachment for ChatGPT', ['file' => $file->original_name]);
                } elseif ($uploadResponse['chatgpt']['type'] === 'text') {
                    $attachments[] = [
                        'type' => 'text',
                        'text' => "Isi dari file {$file->original_name}:\n\n" . $uploadResponse['chatgpt']['content']
                    ];
                    Log::info('Added text attachment for ChatGPT', ['file' => $file->original_name]);
                }
            } else {
                Log::info('No upload response found for provider', [
                    'file' => $file->original_name,
                    'provider' => $providerName,
                    'has_response' => !empty($uploadResponse)
                ]);
            }
        }
        
        Log::info('Prepared attachments for provider', [
            'provider' => $providerName,
            'attachment_count' => count($attachments),
            'attachment_types' => array_column($attachments, 'type')
        ]);
        
        return $attachments;
    }
}
