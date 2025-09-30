<?php

namespace App\Http\Controllers;

use App\Models\AiProvider;
use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AiProviderController extends Controller
{
    /**
     * Menampilkan daftar provider AI
     */
    public function index()
    {
        $providers = AiProvider::where('is_active', true)->get();
        $user = Auth::user();
        
        // Check if user has API keys for each provider
        $providersWithKeys = $providers->map(function($provider) use ($user) {
            $apiKeyField = strtolower($provider->name) . '_api_key';
            $hasApiKey = !empty($user->{$apiKeyField});
            
            return [
                'provider' => $provider,
                'has_api_key' => $hasApiKey,
                'preferred_model' => $user->preferred_models[strtolower($provider->name)] ?? $provider->getDefaultModel()
            ];
        });
        
        return view('ai-providers.index', ['providersWithKeys' => $providersWithKeys]);
    }
    
    /**
     * Menampilkan detail provider dan form pemilihan model
     */
    public function show(Request $request, $providerName)
    {
        // Try multiple variations of provider name to handle case sensitivity
        $provider = AiProvider::where(function($query) use ($providerName) {
            $query->where('name', $providerName)
                  ->orWhere('name', ucfirst($providerName))
                  ->orWhere('name', strtolower($providerName))
                  ->orWhere('name', ucfirst(strtolower($providerName)));
        })
        ->where('is_active', true)
        ->firstOrFail();
        
        $user = Auth::user();
        $apiKeyField = strtolower($provider->name) . '_api_key';
        $hasApiKey = !empty($user->{$apiKeyField});
        
        if (!$hasApiKey) {
            return redirect()->route('api-keys.index')
                ->with('error', 'Anda perlu mengatur API key untuk ' . $provider->name . ' terlebih dahulu.');
        }
        
        // Get available models and configurations
        $availableModels = $provider->getAvailableModels();
        $modelConfigs = $provider->getAllModelConfigs();
        $userPreferredModel = $user->preferred_models[strtolower($provider->name)] ?? $provider->getDefaultModel();
        
        return view('ai-providers.show', [
            'provider' => $provider,
            'availableModels' => $availableModels,
            'modelConfigs' => $modelConfigs,
            'userPreferredModel' => $userPreferredModel
        ]);
    }
    
    /**
     * Membuat chat baru dengan model yang dipilih
     */
    public function createChat(Request $request, $providerName)
    {
        // Try multiple variations of provider name to handle case sensitivity
        $provider = AiProvider::where(function($query) use ($providerName) {
            $query->where('name', $providerName)
                  ->orWhere('name', ucfirst($providerName))
                  ->orWhere('name', strtolower($providerName))
                  ->orWhere('name', ucfirst(strtolower($providerName)));
        })
        ->where('is_active', true)
        ->firstOrFail();
        
        $user = Auth::user();
        $apiKeyField = strtolower($provider->name) . '_api_key';
        $hasApiKey = !empty($user->{$apiKeyField});
        
        if (!$hasApiKey) {
            return redirect()->route('api-keys.index')
                ->with('error', 'Anda perlu mengatur API key untuk ' . $provider->name . ' terlebih dahulu.');
        }
        
        $request->validate([
            'selected_model' => 'nullable|string|in:' . implode(',', $provider->getAvailableModels()),
            'title' => 'nullable|string|max:255'
        ]);
        
        // Use selected model or user's preferred model
        $selectedModel = $request->selected_model ?: 
                        ($user->preferred_models[strtolower($provider->name)] ?? $provider->getDefaultModel());
        
        // Create new chat
        $chat = Chat::create([
            'user_id' => $user->id,
            'ai_provider_id' => $provider->id,
            'title' => $request->title ?: 'Chat Baru dengan ' . $provider->name,
            'selected_model' => $selectedModel,
            'is_active' => true
        ]);
        
        return redirect()->route('chats.show', $chat)
            ->with('success', "Chat baru dengan {$provider->name} (model: {$selectedModel}) berhasil dibuat!");
    }
}
