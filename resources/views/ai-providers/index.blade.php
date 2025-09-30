<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pilih Provider AI') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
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
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900">Pilih Provider AI untuk Chat Baru</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Pilih provider AI yang ingin Anda gunakan. Pastikan Anda sudah mengatur API key untuk provider yang dipilih.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($providersWithKeys as $data)
                            @php
                                $provider = $data['provider'];
                                $hasApiKey = $data['has_api_key'];
                                $preferredModel = $data['preferred_model'];
                            @endphp

                            <div class="relative group">
                                <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-shadow duration-200 overflow-hidden {{ !$hasApiKey ? 'opacity-60' : '' }}">
                                    <!-- Provider Header -->
                                    <div class="p-6 pb-4">
                                        <div class="flex items-center mb-4">
                                            <x-ai-provider-icon :provider="$provider->name" size="48" class="mr-4" />
                                            <div class="flex-1">
                                                <h4 class="text-xl font-semibold text-gray-900">{{ $provider->name }}</h4>
                                                <div class="flex items-center mt-1">
                                                    @if($hasApiKey)
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                            </svg>
                                                            Siap Digunakan
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                            </svg>
                                                            API Key Diperlukan
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <p class="text-sm text-gray-600 mb-4">{{ $provider->description }}</p>

                                        <!-- Preferred Model Info -->
                                        @if($hasApiKey && $preferredModel)
                                            @php $modelConfig = $provider->getModelConfig($preferredModel); @endphp
                                            <div class="bg-gray-50 rounded-lg p-3 mb-4">
                                                <div class="text-xs font-medium text-gray-700 mb-1">Model Preferensi:</div>
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $modelConfig['display_name'] ?? $preferredModel }}
                                                </div>
                                                <div class="flex mt-2 space-x-1">
                                                    @if($modelConfig['supports_vision'] ?? false)
                                                        <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs">👁️ Vision</span>
                                                    @endif
                                                    @if($modelConfig['supports_files'] ?? false)
                                                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">📁 Files</span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        <!-- Available Models Summary -->
                                        <div class="text-xs text-gray-500 mb-4">
                                            {{ count($provider->getAvailableModels()) }} model tersedia
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="px-6 pb-6">
                                        @if($hasApiKey)
                                            <div class="flex space-x-2">
                                                <a href="{{ route('ai-providers.show', strtolower($provider->name)) }}" 
                                                   class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-md transition-colors">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                                    </svg>
                                                    Mulai Chat
                                                </a>
                                            </div>
                                        @else
                                            <div class="flex space-x-2">
                                                <a href="{{ route('api-keys.index') }}" 
                                                   class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-medium rounded-md transition-colors">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                                                    </svg>
                                                    Atur API Key
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Overlay for disabled providers -->
                                @if(!$hasApiKey)
                                    <div class="absolute inset-0 bg-gray-50 bg-opacity-50 flex items-center justify-center rounded-lg">
                                        <div class="text-center">
                                            <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                            </svg>
                                            <p class="text-sm font-medium text-gray-600">API Key Diperlukan</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <!-- Quick Actions -->
                    <div class="mt-8 p-4 bg-gray-50 rounded-lg">
                        <h4 class="text-sm font-medium text-gray-900 mb-3">Aksi Cepat</h4>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('api-keys.index') }}" 
                               class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1721 9z"></path>
                                </svg>
                                Kelola API Keys
                            </a>
                            <a href="{{ route('model-preferences.index') }}" 
                               class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Atur Preferensi Model
                            </a>
                            <a href="{{ route('chats.index') }}" 
                               class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Lihat Riwayat Chat
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 