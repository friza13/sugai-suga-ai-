<?php

namespace App\Http\Controllers;

use App\Models\AiProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiKeyController extends Controller
{
    /**
     * Menampilkan halaman pengaturan API key
     */
    public function index()
    {
        $providers = AiProvider::where('is_active', true)->get();
        $user = Auth::user();
        
        return view('api-keys.index', compact('providers', 'user'));
    }
    
    /**
     * Menampilkan form untuk mengedit API key
     */
    public function edit(Request $request)
    {
        $providerId = $request->input('provider');
        $provider = null;
        
        if ($providerId) {
            $provider = AiProvider::find($providerId);
        }
        
        $providers = AiProvider::where('is_active', true)->get();
        $user = Auth::user();
        
        return view('api-keys.edit', compact('providers', 'provider', 'user'));
    }
    
    /**
     * Menyimpan API key
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'deepseek_api_key' => 'nullable|string',
            'chatgpt_api_key' => 'nullable|string',
            'gemini_api_key' => 'nullable|string',
        ]);
        
        $user->update([
            'deepseek_api_key' => $request->deepseek_api_key,
            'chatgpt_api_key' => $request->chatgpt_api_key,
            'gemini_api_key' => $request->gemini_api_key,
        ]);
        
        if ($request->has('provider_id')) {
            $provider = AiProvider::find($request->provider_id);
            if ($provider) {
                return redirect()->route('chats.create', ['provider' => $provider->id])
                    ->with('success', 'API key berhasil disimpan');
            }
        }
        
        return redirect()->route('dashboard')
            ->with('success', 'API key berhasil disimpan');
    }

    /**
     * Alias untuk method store agar bisa dipanggil dengan PUT/PATCH
     */
    public function update(Request $request)
    {
        return $this->store($request);
    }
}
