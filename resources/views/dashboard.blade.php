@section('title', 'Dashboard - SUGAI')

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard AI Chat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-2xl font-bold mb-6">Selamat datang di AI Chat Platform</h3>
                    <p class="mb-8 text-gray-600 dark:text-gray-400">Pilih provider AI dan mulai berinteraksi dengan kecerdasan buatan.</p>
                    
                    <!-- Provider Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                        <!-- DeepSeek Card -->
                        <div class="bg-gradient-to-br from-gray-900 to-blue-900 p-6 rounded-xl text-white hover:shadow-lg transition-shadow">
                            <div class="flex items-center mb-4">
                                <x-ai-provider-icon provider="deepseek" class="h-12 w-12 mr-3" />
                                <h4 class="text-xl font-semibold">DeepSeek</h4>
                            </div>
                            <p class="text-gray-200 mb-4 text-sm">AI reasoning dan coding yang powerful dari DeepSeek.</p>
                            <a href="{{ route('ai-providers.show', 'deepseek') }}" 
                               class="inline-block bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                Mulai Chat
                            </a>
                        </div>

                        <!-- ChatGPT Card -->
                        <div class="bg-gradient-to-br from-green-600 to-green-800 p-6 rounded-xl text-white hover:shadow-lg transition-shadow">
                            <div class="flex items-center mb-4">
                                <x-ai-provider-icon provider="chatgpt" class="h-12 w-12 mr-3" />
                                <h4 class="text-xl font-semibold">ChatGPT</h4>
                            </div>
                            <p class="text-green-100 mb-4 text-sm">AI conversational yang canggih dari OpenAI.</p>
                            <a href="{{ route('ai-providers.show', 'chatgpt') }}" 
                               class="inline-block bg-green-500 hover:bg-green-600 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                Mulai Chat
                            </a>
                        </div>

                        <!-- Gemini Card -->
                        <div class="bg-gradient-to-br from-blue-600 to-purple-600 p-6 rounded-xl text-white hover:shadow-lg transition-shadow">
                            <div class="flex items-center mb-4">
                                <x-ai-provider-icon provider="gemini" class="h-12 w-12 mr-3" />
                                <h4 class="text-xl font-semibold">Gemini</h4>
                            </div>
                            <p class="text-blue-100 mb-4 text-sm">AI multimodal dari Google dengan kemampuan luas.</p>
                            <a href="{{ route('ai-providers.show', 'gemini') }}" 
                               class="inline-block bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                Mulai Chat
                            </a>
                        </div>
                    </div>

                    <!-- Management Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
                        <!-- Chat Baru -->
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow">
                            <div class="p-6">
                                <div class="text-center">
                                    <div class="mb-4">
                                        <svg class="w-12 h-12 mx-auto text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">Chat Baru</h3>
                                    <p class="text-sm text-gray-600 mb-4">Mulai percakapan baru dengan AI pilihan Anda</p>
                                    <a href="{{ route('ai-providers.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-md transition-colors">
                                        Mulai Chat
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Riwayat Chat -->
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow">
                            <div class="p-6">
                                <div class="text-center">
                                    <div class="mb-4">
                                        <svg class="w-12 h-12 mx-auto text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">Riwayat Chat</h3>
                                    <p class="text-sm text-gray-600 mb-4">Lihat dan lanjutkan percakapan sebelumnya</p>
                                    <a href="{{ route('chats.index') }}" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md transition-colors">
                                        Lihat Riwayat
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Upload File -->
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow">
                            <div class="p-6">
                                <div class="text-center">
                                    <div class="mb-4">
                                        <svg class="w-12 h-12 mx-auto text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">Upload File</h3>
                                    <p class="text-sm text-gray-600 mb-4">Upload gambar dan dokumen untuk dianalisis AI</p>
                                    <a href="{{ route('file-uploads.index') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-md transition-colors">
                                        Kelola File
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Preferensi Model -->
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow">
                            <div class="p-6">
                                <div class="text-center">
                                    <div class="mb-4">
                                        <svg class="w-12 h-12 mx-auto text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">Preferensi Model</h3>
                                    <p class="text-sm text-gray-600 mb-4">Atur model AI favorit untuk setiap provider</p>
                                    <a href="{{ route('model-preferences.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition-colors">
                                        Atur Model
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Pengaturan API Key -->
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow">
                            <div class="p-6">
                                <div class="text-center">
                                    <div class="mb-4">
                                        <svg class="w-12 h-12 mx-auto text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">Pengaturan API Key</h3>
                                    <p class="text-sm text-gray-600 mb-4">Kelola API key untuk berbagai provider AI</p>
                                    <a href="{{ route('api-keys.index') }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-medium rounded-md transition-colors">
                                        Atur API Key
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
