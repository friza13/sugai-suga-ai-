<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ApiKeyController;
use App\Http\Controllers\AiProviderController;
use App\Http\Controllers\FileUploadController;
use App\Http\Controllers\ModelPreferenceController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // AI Provider routes
    Route::get('/ai-providers', [AiProviderController::class, 'index'])->name('ai-providers.index');
    Route::get('/ai-providers/{provider}', [AiProviderController::class, 'show'])->name('ai-providers.show');
    Route::post('/ai-providers/{provider}/create-chat', [AiProviderController::class, 'createChat'])
        ->middleware('throttle:30,1')
        ->name('ai-providers.create-chat');
    
    // API Key routes (rate limited untuk keamanan)
    Route::get('/api-keys', [ApiKeyController::class, 'index'])->name('api-keys.index');
    Route::post('/api-keys', [ApiKeyController::class, 'store'])
        ->middleware('throttle:10,1') // 10 requests per minute
        ->name('api-keys.store');
    
    // Model Preference routes
    Route::get('/model-preferences', [ModelPreferenceController::class, 'index'])->name('model-preferences.index');
    Route::post('/model-preferences', [ModelPreferenceController::class, 'store'])
        ->middleware('throttle:20,1') // 20 requests per minute
        ->name('model-preferences.store');
    Route::get('/model-preferences/reset/{provider?}', [ModelPreferenceController::class, 'reset'])->name('model-preferences.reset');
    Route::get('/model-preferences/models/{provider}', [ModelPreferenceController::class, 'getAvailableModels'])->name('model-preferences.models');
    
    // Chat routes
    Route::get('/chats', [ChatController::class, 'index'])->name('chats.index');
    Route::get('/chats/{chat}', [ChatController::class, 'show'])->name('chats.show');
    Route::post('/chats', [ChatController::class, 'store'])
        ->middleware('throttle:30,1')
        ->name('chats.store');
    Route::delete('/chats/{chat}', [ChatController::class, 'destroy'])->name('chats.destroy');
    
    // Message routes (heavy rate limiting untuk AI calls)
    Route::post('/chats/{chat}/messages', [MessageController::class, 'store'])
        ->middleware('throttle:30,1')
        ->name('messages.store');
    
    // File upload routes (strict rate limiting)
    Route::get('/file-uploads', [FileUploadController::class, 'index'])->name('file-uploads.index');
    Route::post('/file-uploads', [FileUploadController::class, 'upload'])
        ->middleware('throttle:10,1')
        ->name('file-uploads.upload');
    Route::delete('/file-uploads/{fileUpload}', [FileUploadController::class, 'delete'])->name('file-uploads.delete');
    Route::get('/file-uploads/{fileUpload}/chat/{provider}', [FileUploadController::class, 'getFileForChat'])->name('file-uploads.chat');
    
    // Debug route untuk test upload sederhana (rate limited)
    Route::post('/debug-upload', function(Request $request) {
        try {
            Log::info('Debug upload test started');
            
            if (!$request->hasFile('file')) {
                return response()->json(['error' => 'No file uploaded'], 400);
            }
            
            $file = $request->file('file');
            Log::info('File received', [
                'name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getMimeType()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Debug upload test passed',
                'file_info' => [
                    'name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType()
                ]
            ]);
            
        } catch (Exception $e) {
            Log::error('Debug upload error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    })->middleware('throttle:10,1')->name('debug.upload');
});

require __DIR__.'/auth.php';
