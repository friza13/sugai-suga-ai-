<?php

namespace Database\Seeders;

use App\Models\AiProvider;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AiProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $providers = [
            [
                'name' => 'DeepSeek',
                'logo' => 'deepseek-logo.svg',
                'api_url' => 'https://api.deepseek.com/v1/chat/completions',
                'description' => 'AI reasoning dan coding yang powerful dari DeepSeek',
                'is_active' => true,
                'default_model' => 'deepseek-chat',
                'available_models' => [
                    'deepseek-chat',
                    'deepseek-coder',
                    'deepseek-reasoner'
                ],
                'model_configs' => [
                    'deepseek-chat' => [
                        'display_name' => 'DeepSeek Chat',
                        'description' => 'Model untuk percakapan umum',
                        'max_tokens' => 4096,
                        'temperature' => 0.7,
                        'top_p' => 0.9,
                        'supports_streaming' => true,
                        'supports_vision' => false,
                        'supports_files' => false
                    ],
                    'deepseek-coder' => [
                        'display_name' => 'DeepSeek Coder',
                        'description' => 'Model khusus untuk coding dan programming',
                        'max_tokens' => 8192,
                        'temperature' => 0.3,
                        'top_p' => 0.8,
                        'supports_streaming' => true,
                        'supports_vision' => false,
                        'supports_files' => false
                    ],
                    'deepseek-reasoner' => [
                        'display_name' => 'DeepSeek Reasoner',
                        'description' => 'Model untuk reasoning dan analisis mendalam',
                        'max_tokens' => 4096,
                        'temperature' => 0.5,
                        'top_p' => 0.9,
                        'supports_streaming' => false,
                        'supports_vision' => false,
                        'supports_files' => false
                    ]
                ]
            ],
            [
                'name' => 'ChatGPT',
                'logo' => 'chatgpt-logo.svg',
                'api_url' => 'https://api.openai.com/v1/chat/completions',
                'description' => 'AI conversational yang canggih dari OpenAI',
                'is_active' => true,
                'default_model' => 'gpt-4o-mini',
                'available_models' => [
                    'gpt-4o-mini',
                    'gpt-4o',
                    'gpt-4-turbo',
                    'gpt-4',
                    'gpt-3.5-turbo'
                ],
                'model_configs' => [
                    'gpt-3.5-turbo' => [
                        'display_name' => 'GPT-3.5 Turbo',
                        'description' => 'Model cepat dan efisien untuk percakapan',
                        'max_tokens' => 4096,
                        'temperature' => 0.7,
                        'top_p' => 1,
                        'supports_vision' => false,
                        'supports_streaming' => true,
                        'supports_files' => false
                    ],
                    'gpt-4' => [
                        'display_name' => 'GPT-4',
                        'description' => 'Model paling canggih untuk tugas kompleks',
                        'max_tokens' => 8192,
                        'temperature' => 0.7,
                        'top_p' => 1,
                        'supports_vision' => false,
                        'supports_streaming' => true,
                        'supports_files' => false
                    ],
                    'gpt-4-turbo' => [
                        'display_name' => 'GPT-4 Turbo',
                        'description' => 'GPT-4 dengan performa lebih cepat',
                        'max_tokens' => 4096,
                        'temperature' => 0.7,
                        'top_p' => 1,
                        'supports_vision' => true,
                        'supports_streaming' => true,
                        'supports_files' => true
                    ],
                    'gpt-4o' => [
                        'display_name' => 'GPT-4o',
                        'description' => 'Model multimodal terbaru dari OpenAI',
                        'max_tokens' => 4096,
                        'temperature' => 0.7,
                        'top_p' => 1,
                        'supports_vision' => true,
                        'supports_streaming' => true,
                        'supports_files' => true
                    ],
                    'gpt-4o-mini' => [
                        'display_name' => 'GPT-4o Mini',
                        'description' => 'Versi ringan GPT-4o dengan harga lebih murah',
                        'max_tokens' => 16384,
                        'temperature' => 0.7,
                        'top_p' => 1,
                        'supports_vision' => true,
                        'supports_streaming' => true,
                        'supports_files' => true
                    ]
                ]
            ],
            [
                'name' => 'gemini',
                'logo' => 'gemini-logo.svg',
                'api_url' => 'https://generativelanguage.googleapis.com/v1beta',
                'description' => 'Google\'s most capable multimodal AI model',
                'is_active' => true,
                'default_model' => 'gemini-2.5-flash-preview',
                'available_models' => [
                    'gemini-2.5-flash-preview',
                    'gemini-2.5-pro-preview', 
                    'gemini-2.0-flash', 
                    'gemini-2.0-flash-lite',
                    'gemini-1.5-flash', 
                    'gemini-1.5-flash-8b', 
                    'gemini-1.5-pro'
                ],
                'model_configs' => [
                    'gemini-2.5-flash-preview' => [
                        'display_name' => 'Gemini 2.5 Flash Preview',
                        'description' => 'Latest hybrid reasoning model - FREE in Google AI Studio',
                        'max_tokens' => 65536,
                        'temperature' => 1.0,
                        'top_p' => 0.9,
                        'top_k' => 40,
                        'supports_vision' => true,
                        'supports_files' => true,
                        'supports_streaming' => true,
                        'supports_thinking' => true,
                        'is_free_tier' => true,
                        'pricing_note' => 'Free with rate limits'
                    ],
                    'gemini-2.5-pro-preview' => [
                        'display_name' => 'Gemini 2.5 Pro Preview',
                        'description' => 'Most advanced reasoning model - FREE PREVIEW with rate limits',
                        'max_tokens' => 65536,
                        'temperature' => 1.0,
                        'top_p' => 0.9,
                        'top_k' => 40,
                        'supports_vision' => true,
                        'supports_files' => true,
                        'supports_streaming' => true,
                        'supports_thinking' => true,
                        'is_free_tier' => true,
                        'pricing_note' => 'FREE PREVIEW - Limited rate limits'
                    ],
                    'gemini-2.0-flash' => [
                        'display_name' => 'Gemini 2.0 Flash',
                        'description' => 'Powerful workhorse model - FREE in Google AI Studio',
                        'max_tokens' => 8192,
                        'temperature' => 1.0,
                        'top_p' => 0.9,
                        'top_k' => 40,
                        'supports_vision' => true,
                        'supports_files' => true,
                        'supports_streaming' => true,
                        'supports_thinking' => true,
                        'is_free_tier' => true,
                        'pricing_note' => 'Free with rate limits'
                    ],
                    'gemini-2.0-flash-lite' => [
                        'display_name' => 'Gemini 2.0 Flash Lite',
                        'description' => 'Optimized for cost efficiency - FREE in Google AI Studio',
                        'max_tokens' => 8192,
                        'temperature' => 1.0,
                        'top_p' => 0.9,
                        'top_k' => 40,
                        'supports_vision' => true,
                        'supports_files' => true,
                        'supports_streaming' => true,
                        'supports_thinking' => false,
                        'is_free_tier' => true,
                        'pricing_note' => 'Free with rate limits'
                    ],
                    'gemini-1.5-flash' => [
                        'display_name' => 'Gemini 1.5 Flash',
                        'description' => 'Fast and versatile multimodal model - FREE in Google AI Studio',
                        'max_tokens' => 8192,
                        'temperature' => 1.0,
                        'top_p' => 0.9,
                        'top_k' => 40,
                        'supports_vision' => true,
                        'supports_files' => true,
                        'supports_streaming' => true,
                        'supports_thinking' => false,
                        'is_free_tier' => true,
                        'pricing_note' => 'Free with rate limits'
                    ],
                    'gemini-1.5-flash-8b' => [
                        'display_name' => 'Gemini 1.5 Flash-8B',
                        'description' => 'Small model for lower intelligence tasks - FREE',
                        'max_tokens' => 8192,
                        'temperature' => 1.0,
                        'top_p' => 0.9,
                        'top_k' => 40,
                        'supports_vision' => true,
                        'supports_files' => true,
                        'supports_streaming' => true,
                        'supports_thinking' => false,
                        'is_free_tier' => true,
                        'pricing_note' => 'Free with rate limits'
                    ],
                    'gemini-1.5-pro' => [
                        'display_name' => 'Gemini 1.5 Pro',
                        'description' => 'Mid-size multimodal model - FREE in Google AI Studio',
                        'max_tokens' => 8192,
                        'temperature' => 1.0,
                        'top_p' => 0.9,
                        'top_k' => 40,
                        'supports_vision' => true,
                        'supports_files' => true,
                        'supports_streaming' => true,
                        'supports_thinking' => false,
                        'is_free_tier' => true,
                        'pricing_note' => 'Free with rate limits'
                    ]
                ]
            ]
        ];

        foreach ($providers as $providerData) {
            AiProvider::updateOrCreate(
                ['name' => $providerData['name']],
                $providerData
            );
        }
    }
}
