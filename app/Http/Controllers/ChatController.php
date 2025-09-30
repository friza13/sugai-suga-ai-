<?php

namespace App\Http\Controllers;

use App\Models\AiProvider;
use App\Models\Chat;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    /**
     * Menampilkan daftar chat pengguna
     */
    public function index()
    {
        $chats = Auth::user()->chats()
                    ->with('aiProvider')
                    ->where('is_active', true)
                    ->orderBy('updated_at', 'desc')
                    ->get();
        
        return view('chats.index', compact('chats'));
    }
    
    /**
     * Membuat chat baru
     */
    public function create(Request $request)
    {
        $providerId = $request->input('provider');
        $provider = AiProvider::findOrFail($providerId);
        
        // Check if user has API key for this provider
        $user = auth()->user();
        $apiKeyField = strtolower($provider->name) . '_api_key';
        
        if (!$user->{$apiKeyField}) {
            return redirect()->route('api-keys.edit', ['provider' => $provider->id])
                ->with('message', 'Silakan masukkan API key untuk ' . $provider->name . ' terlebih dahulu');
        }
        
        // Create a new chat
        $chat = Chat::create([
            'user_id' => $user->id,
            'ai_provider_id' => $provider->id,
            'title' => 'Chat Baru',
            'is_active' => true
        ]);
        
        return redirect()->route('chats.show', $chat);
    }
    
    /**
     * Menampilkan chat
     */
    public function show(Chat $chat)
    {
        // Authorization check
        if ($chat->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $messages = $chat->messages()->orderBy('created_at', 'asc')->get();
        $chats = Auth::user()->chats()
                    ->with('aiProvider')
                    ->where('is_active', true)
                    ->orderBy('updated_at', 'desc')
                    ->get();
        
        return view('chats.show', compact('chat', 'messages', 'chats'));
    }
    
    /**
     * Memperbarui judul chat
     */
    public function update(Request $request, Chat $chat)
    {
        // Authorization check
        if ($chat->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $request->validate([
            'title' => 'required|string|max:255',
        ]);
        
        $chat->update([
            'title' => $request->title,
        ]);
        
        return redirect()->back()->with('success', 'Judul chat berhasil diperbarui');
    }
    
    /**
     * Menghapus chat (soft delete)
     */
    public function destroy(Chat $chat)
    {
        // Authorization check
        if ($chat->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $chat->update([
            'is_active' => false
        ]);
        
        return redirect()->route('chats.index')->with('success', 'Chat berhasil dihapus');
    }
}
