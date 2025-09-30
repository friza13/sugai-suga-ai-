<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AiProvider extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'logo',
        'api_url',
        'description',
        'is_active',
        'default_model',
        'available_models',
        'model_configs',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'available_models' => 'array',
        'model_configs' => 'array',
    ];

    // Default model configurations for each provider
    const DEFAULT_MODEL_CONFIGS = [
        'deepseek' => [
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
                    'supports_streaming' => true
                ],
                'deepseek-coder' => [
                    'display_name' => 'DeepSeek Coder',
                    'description' => 'Model khusus untuk coding',
                    'max_tokens' => 8192,
                    'temperature' => 0.3,
                    'top_p' => 0.8,
                    'supports_streaming' => true
                ],
                'deepseek-reasoner' => [
                    'display_name' => 'DeepSeek Reasoner',
                    'description' => 'Model untuk reasoning dan analisis',
                    'max_tokens' => 4096,
                    'temperature' => 0.5,
                    'top_p' => 0.9,
                    'supports_streaming' => false
                ]
            ]
        ],
        'chatgpt' => [
            'default_model' => 'gpt-3.5-turbo',
            'available_models' => [
                'gpt-3.5-turbo',
                'gpt-4',
                'gpt-4-turbo',
                'gpt-4o',
                'gpt-4o-mini'
            ],
            'model_configs' => [
                'gpt-3.5-turbo' => [
                    'display_name' => 'GPT-3.5 Turbo',
                    'description' => 'Model cepat dan efisien',
                    'max_tokens' => 4096,
                    'temperature' => 0.7,
                    'top_p' => 1,
                    'supports_vision' => false,
                    'supports_streaming' => true
                ],
                'gpt-4' => [
                    'display_name' => 'GPT-4',
                    'description' => 'Model paling canggih',
                    'max_tokens' => 8192,
                    'temperature' => 0.7,
                    'top_p' => 1,
                    'supports_vision' => false,
                    'supports_streaming' => true
                ],
                'gpt-4-turbo' => [
                    'display_name' => 'GPT-4 Turbo',
                    'description' => 'GPT-4 dengan performa lebih cepat',
                    'max_tokens' => 4096,
                    'temperature' => 0.7,
                    'top_p' => 1,
                    'supports_vision' => true,
                    'supports_streaming' => true
                ],
                'gpt-4o' => [
                    'display_name' => 'GPT-4o',
                    'description' => 'Model multimodal terbaru',
                    'max_tokens' => 4096,
                    'temperature' => 0.7,
                    'top_p' => 1,
                    'supports_vision' => true,
                    'supports_streaming' => true
                ],
                'gpt-4o-mini' => [
                    'display_name' => 'GPT-4o Mini',
                    'description' => 'Versi ringan GPT-4o',
                    'max_tokens' => 16384,
                    'temperature' => 0.7,
                    'top_p' => 1,
                    'supports_vision' => true,
                    'supports_streaming' => true
                ]
            ]
        ],
        'gemini' => [
            'default_model' => 'gemini-2.0-flash',
            'available_models' => [
                'gemini-2.0-flash', 'gemini-2.0-flash-lite', 'gemini-1.5-flash', 
                'gemini-1.5-flash-8b', 'gemini-1.5-pro'
            ],
            'model_configs' => [
                'gemini-2.0-flash' => [
                    'display_name' => 'Gemini 2.0 Flash',
                    'description' => 'Next-gen features with superior speed, native tool use, and 1M token context',
                    'max_tokens' => 1048576,
                    'temperature' => 1.0,
                    'top_p' => 0.9,
                    'top_k' => 40,
                    'supports_vision' => true,
                    'supports_files' => true,
                    'supports_streaming' => true,
                ],
                'gemini-2.0-flash-lite' => [
                    'display_name' => 'Gemini 2.0 Flash Lite',
                    'description' => 'Optimized for cost efficiency and low latency',
                    'max_tokens' => 1048576,
                    'temperature' => 1.0,
                    'top_p' => 0.9,
                    'top_k' => 40,
                    'supports_vision' => true,
                    'supports_files' => true,
                    'supports_streaming' => true,
                ],
                'gemini-1.5-flash' => [
                    'display_name' => 'Gemini 1.5 Flash',
                    'description' => 'Fast and versatile multimodal model for scaling across diverse tasks',
                    'max_tokens' => 1048576,
                    'temperature' => 1.0,
                    'top_p' => 0.9,
                    'top_k' => 40,
                    'supports_vision' => true,
                    'supports_files' => true,
                    'supports_streaming' => true,
                ],
                'gemini-1.5-flash-8b' => [
                    'display_name' => 'Gemini 1.5 Flash-8B',
                    'description' => 'Small model designed for lower intelligence tasks',
                    'max_tokens' => 1048576,
                    'temperature' => 1.0,
                    'top_p' => 0.9,
                    'top_k' => 40,
                    'supports_vision' => true,
                    'supports_files' => true,
                    'supports_streaming' => true,
                ],
                'gemini-1.5-pro' => [
                    'display_name' => 'Gemini 1.5 Pro',
                    'description' => 'Mid-size multimodal model optimized for wide-range reasoning tasks',
                    'max_tokens' => 2097152,
                    'temperature' => 1.0,
                    'top_p' => 0.9,
                    'top_k' => 40,
                    'supports_vision' => true,
                    'supports_files' => true,
                    'supports_streaming' => true,
                ],
            ]
        ]
    ];

    public function chats(): HasMany
    {
        return $this->hasMany(Chat::class);
    }

    /**
     * Get available models for this provider
     */
    public function getAvailableModels(): array
    {
        // If available_models is set in database, use it
        if (!empty($this->available_models)) {
            // Ensure it's an array (handle both array and JSON string cases)
            if (is_array($this->available_models)) {
                return $this->available_models;
            } elseif (is_string($this->available_models)) {
                $decoded = json_decode($this->available_models, true);
                return is_array($decoded) ? $decoded : [];
            }
        }

        // Otherwise, use default configuration
        $providerName = strtolower($this->name);
        return self::DEFAULT_MODEL_CONFIGS[$providerName]['available_models'] ?? [];
    }

    /**
     * Get default model for this provider
     */
    public function getDefaultModel(): string
    {
        // If default_model is set in database, use it
        if (!empty($this->default_model) && is_string($this->default_model)) {
            return $this->default_model;
        }

        // Otherwise, use default configuration
        $providerName = strtolower($this->name);
        return self::DEFAULT_MODEL_CONFIGS[$providerName]['default_model'] ?? '';
    }

    /**
     * Get configuration for a specific model
     */
    public function getModelConfig(string $modelName): array
    {
        // Check if model_configs is set in database
        if (!empty($this->model_configs) && isset($this->model_configs[$modelName])) {
            return $this->model_configs[$modelName];
        }

        // Otherwise, use default configuration
        $providerName = strtolower($this->name);
        return self::DEFAULT_MODEL_CONFIGS[$providerName]['model_configs'][$modelName] ?? [];
    }

    /**
     * Get all model configurations for this provider
     */
    public function getAllModelConfigs(): array
    {
        // If model_configs is set in database, use it
        if (!empty($this->model_configs)) {
            // Ensure it's an array (handle both array and JSON string cases)
            if (is_array($this->model_configs)) {
                return $this->model_configs;
            } elseif (is_string($this->model_configs)) {
                $decoded = json_decode($this->model_configs, true);
                return is_array($decoded) ? $decoded : [];
            }
        }

        // Otherwise, use default configuration
        $providerName = strtolower($this->name);
        return self::DEFAULT_MODEL_CONFIGS[$providerName]['model_configs'] ?? [];
    }

    /**
     * Update model configuration
     */
    public function updateModelConfig(string $modelName, array $config): void
    {
        $modelConfigs = $this->getAllModelConfigs();
        $modelConfigs[$modelName] = array_merge($modelConfigs[$modelName] ?? [], $config);
        
        $this->update([
            'model_configs' => $modelConfigs
        ]);
    }

    /**
     * Add new available model
     */
    public function addAvailableModel(string $modelName, array $config = []): void
    {
        $availableModels = $this->getAvailableModels();
        
        if (!in_array($modelName, $availableModels)) {
            $availableModels[] = $modelName;
            $this->update(['available_models' => $availableModels]);
        }

        if (!empty($config)) {
            $this->updateModelConfig($modelName, $config);
        }
    }

    /**
     * Remove available model
     */
    public function removeAvailableModel(string $modelName): void
    {
        $availableModels = $this->getAvailableModels();
        $availableModels = array_values(array_filter($availableModels, fn($model) => $model !== $modelName));
        
        $modelConfigs = $this->getAllModelConfigs();
        unset($modelConfigs[$modelName]);
        
        $this->update([
            'available_models' => $availableModels,
            'model_configs' => $modelConfigs
        ]);
    }

    /**
     * Check if model supports vision
     */
    public function modelSupportsVision(string $modelName): bool
    {
        $config = $this->getModelConfig($modelName);
        return $config['supports_vision'] ?? false;
    }

    /**
     * Check if model supports file uploads
     */
    public function modelSupportsFiles(string $modelName): bool
    {
        $config = $this->getModelConfig($modelName);
        return $config['supports_files'] ?? false;
    }
}
