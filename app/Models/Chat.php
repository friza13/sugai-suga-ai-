<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chat extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ai_provider_id',
        'title',
        'selected_model',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function aiProvider(): BelongsTo
    {
        return $this->belongsTo(AiProvider::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }
    
    /**
     * Get the selected model for this chat or fallback to provider default
     */
    public function getSelectedModel(): string
    {
        if (!empty($this->selected_model)) {
            return $this->selected_model;
        }
        
        // Fallback to user's preferred model
        $userPreferredModel = $this->user->preferred_models[strtolower($this->aiProvider->name)] ?? null;
        if ($userPreferredModel) {
            return $userPreferredModel;
        }
        
        // Final fallback to provider default
        return $this->aiProvider->getDefaultModel();
    }
    
    /**
     * Get model configuration for this chat
     */
    public function getModelConfig(): array
    {
        $selectedModel = $this->getSelectedModel();
        return $this->aiProvider->getModelConfig($selectedModel);
    }
    
    /**
     * Check if the selected model supports vision
     */
    public function modelSupportsVision(): bool
    {
        $config = $this->getModelConfig();
        return $config['supports_vision'] ?? false;
    }
    
    /**
     * Check if the selected model supports file uploads
     */
    public function modelSupportsFiles(): bool
    {
        $config = $this->getModelConfig();
        return $config['supports_files'] ?? false;
    }
    
    /**
     * Get display name for the selected model
     */
    public function getModelDisplayName(): string
    {
        $config = $this->getModelConfig();
        return $config['display_name'] ?? $this->getSelectedModel();
    }
}
