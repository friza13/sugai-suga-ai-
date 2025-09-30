<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pengaturan API Key') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8">
                    <!-- Back Button -->
                    <div class="mb-6">
                        <a href="{{ route('dashboard') }}" 
                           class="inline-flex items-center text-indigo-600 hover:text-indigo-800 text-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            Kembali ke Dashboard
                        </a>
                    </div>

                    <!-- Header -->
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Kelola API Keys</h3>
                        <p class="text-gray-600">
                            Masukkan API key untuk setiap provider AI yang ingin Anda gunakan. API key digunakan untuk mengakses layanan AI dan disimpan dengan aman.
                        </p>
                    </div>
                    
                    <form action="{{ route('api-keys.store') }}" method="POST" class="space-y-8">
                        @csrf
                        
                        <!-- DeepSeek API Key -->
                        <div class="border border-gray-200 rounded-lg p-6 hover:border-gray-300 transition-colors">
                            <div class="flex items-start">
                                <x-ai-provider-icon provider="deepseek" size="48" class="mr-4 mt-1" />
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-3">
                                        <h4 class="text-lg font-semibold text-gray-900">DeepSeek</h4>
                                        @if($user->deepseek_api_key)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                                Dikonfigurasi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                </svg>
                                                Belum Dikonfigurasi
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-gray-600 mb-4">
                                        AI reasoning dan coding yang powerful dengan kemampuan analisis mendalam.
                                    </p>
                                    <div class="space-y-3">
                                        <label for="deepseek_api_key" class="block text-sm font-medium text-gray-700">
                                            DeepSeek API Key
                                        </label>
                                        <input type="password" 
                                               name="deepseek_api_key" 
                                               id="deepseek_api_key" 
                                               value="{{ old('deepseek_api_key', $user->deepseek_api_key) }}" 
                                               class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                               placeholder="Masukkan DeepSeek API key">
                                        <p class="text-xs text-gray-500">
                                            Dapatkan API key gratis dari 
                                            <a href="https://platform.deepseek.com/" target="_blank" class="text-indigo-600 hover:text-indigo-800 underline">
                                                DeepSeek Platform
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- ChatGPT API Key -->
                        <div class="border border-gray-200 rounded-lg p-6 hover:border-gray-300 transition-colors">
                            <div class="flex items-start">
                                <x-ai-provider-icon provider="chatgpt" size="48" class="mr-4 mt-1" />
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-3">
                                        <h4 class="text-lg font-semibold text-gray-900">ChatGPT</h4>
                                        @if($user->chatgpt_api_key)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                                Dikonfigurasi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                </svg>
                                                Belum Dikonfigurasi
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-gray-600 mb-4">
                                        AI conversational yang canggih dari OpenAI dengan kemampuan analisis dan creative writing.
                                    </p>
                                    <div class="space-y-3">
                                        <label for="chatgpt_api_key" class="block text-sm font-medium text-gray-700">
                                            OpenAI API Key
                                        </label>
                                        <input type="password" 
                                               name="chatgpt_api_key" 
                                               id="chatgpt_api_key" 
                                               value="{{ old('chatgpt_api_key', $user->chatgpt_api_key) }}" 
                                               class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                               placeholder="Masukkan OpenAI API key">
                                        <p class="text-xs text-gray-500">
                                            Dapatkan API key dari 
                                            <a href="https://platform.openai.com/api-keys" target="_blank" class="text-indigo-600 hover:text-indigo-800 underline">
                                                OpenAI Platform
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Gemini API Key -->
                        <div class="border border-gray-200 rounded-lg p-6 hover:border-gray-300 transition-colors">
                            <div class="flex items-start">
                                <x-ai-provider-icon provider="gemini" size="48" class="mr-4 mt-1" />
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-3">
                                        <h4 class="text-lg font-semibold text-gray-900">Gemini</h4>
                                        @if($user->gemini_api_key)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                                Dikonfigurasi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                </svg>
                                                Belum Dikonfigurasi
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-gray-600 mb-4">
                                        AI multimodal dari Google dengan kemampuan vision, analisis dokumen, dan reasoning.
                                    </p>
                                    <div class="space-y-3">
                                        <label for="gemini_api_key" class="block text-sm font-medium text-gray-700">
                                            Google AI API Key
                                        </label>
                                        <input type="password" 
                                               name="gemini_api_key" 
                                               id="gemini_api_key" 
                                               value="{{ old('gemini_api_key', $user->gemini_api_key) }}" 
                                               class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                               placeholder="Masukkan Google AI API key">
                                        <p class="text-xs text-gray-500">
                                            Dapatkan API key gratis dari 
                                            <a href="https://makersuite.google.com/app/apikey" target="_blank" class="text-indigo-600 hover:text-indigo-800 underline">
                                                Google AI Studio
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                            <div class="text-sm text-gray-500">
                                API key Anda disimpan dengan aman dan hanya digunakan untuk berkomunikasi dengan provider AI.
                            </div>
                            <button type="submit" 
                                    class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-md transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Simpan API Keys
                            </button>
                        </div>
                    </form>

                    <!-- Quick Actions -->
                    <div class="mt-8 p-4 bg-gray-50 rounded-lg">
                        <h4 class="text-sm font-medium text-gray-900 mb-3">Aksi Selanjutnya</h4>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('ai-providers.index') }}" 
                               class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                Mulai Chat
                            </a>
                            <a href="{{ route('model-preferences.index') }}" 
                               class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Atur Preferensi Model
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 