<?php

namespace App\Http\Controllers;

use App\Models\AiProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ModelPreferenceController extends Controller
{
    /**
     * Menampilkan halaman pengaturan preferensi model
     */
    public function index()
    {
        $user = Auth::user();
        $providers = AiProvider::where('is_active', true)->get();
        
        // Prepare data with model configurations
        $providersData = $providers->map(function($provider) use ($user) {
            $availableModels = $provider->getAvailableModels();
            $modelConfigs = $provider->getAllModelConfigs();
            $userPreferredModel = $user->preferred_models[strtolower($provider->name)] ?? $provider->getDefaultModel();
            
            return [
                'provider' => $provider,
                'available_models' => $availableModels,
                'model_configs' => $modelConfigs,
                'user_preferred_model' => $userPreferredModel,
                'has_api_key' => !empty($user->{strtolower($provider->name) . '_api_key'})
            ];
        });
        
        return view('model-preferences.index', [
            'providersData' => $providersData
        ]);
    }
    
    /**
     * Menyimpan preferensi model pengguna
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $providers = AiProvider::where('is_active', true)->get();
        
        // Validasi input
        $rules = [];
        foreach ($providers as $provider) {
            $providerKey = strtolower($provider->name);
            $availableModels = $provider->getAvailableModels();
            
            $rules[$providerKey . '_model'] = 'nullable|in:' . implode(',', $availableModels);
        }
        
        $request->validate($rules);
        
        // Update preferensi user
        $preferredModels = $user->preferred_models ?? [];
        
        foreach ($providers as $provider) {
            $providerKey = strtolower($provider->name);
            $selectedModel = $request->input($providerKey . '_model');
            
            if ($selectedModel) {
                $preferredModels[$providerKey] = $selectedModel;
            }
        }
        
        $user->update([
            'preferred_models' => $preferredModels
        ]);
        
        return redirect()->route('model-preferences.index')
            ->with('success', 'Preferensi model berhasil disimpan!');
    }
    
    /**
     * Reset preferensi model ke default
     */
    public function reset(Request $request, $provider = null)
    {
        $user = Auth::user();
        $preferredModels = $user->preferred_models ?? [];
        
        if ($provider) {
            // Reset provider tertentu
            $aiProvider = AiProvider::where('name', ucfirst($provider))->first();
            if ($aiProvider) {
                $providerKey = strtolower($aiProvider->name);
                unset($preferredModels[$providerKey]);
            }
        } else {
            // Reset semua
            $preferredModels = [];
        }
        
        $user->update([
            'preferred_models' => $preferredModels
        ]);
        
        $message = $provider ? 
            "Preferensi model {$provider} berhasil direset!" : 
            'Semua preferensi model berhasil direset!';
            
        return redirect()->route('model-preferences.index')
            ->with('success', $message);
    }
    
    /**
     * Get available models for a provider (AJAX)
     */
    public function getAvailableModels(Request $request, $provider)
    {
        $aiProvider = AiProvider::where('name', ucfirst($provider))->first();
        
        if (!$aiProvider) {
            return response()->json(['error' => 'Provider tidak ditemukan'], 404);
        }
        
        $availableModels = $aiProvider->getAvailableModels();
        $modelConfigs = $aiProvider->getAllModelConfigs();
        
        $modelsWithConfigs = [];
        foreach ($availableModels as $model) {
            $config = $modelConfigs[$model] ?? [];
            $modelsWithConfigs[] = [
                'name' => $model,
                'display_name' => $config['display_name'] ?? $model,
                'description' => $config['description'] ?? '',
                'supports_vision' => $config['supports_vision'] ?? false,
                'supports_files' => $config['supports_files'] ?? false,
                'max_tokens' => $config['max_tokens'] ?? 0
            ];
        }
        
        return response()->json([
            'models' => $modelsWithConfigs,
            'default_model' => $aiProvider->getDefaultModel()
        ]);
    }
}
