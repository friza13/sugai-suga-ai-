<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Preferensi Model AI') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">Atur Preferensi Model</h3>
                            <p class="mt-1 text-sm text-gray-600">
                                Pilih model default untuk setiap provider AI. Model yang dipilih akan menjadi prioritas utama saat memulai chat baru.
                            </p>
                        </div>
                        <div class="flex space-x-2">
                            <button type="button" 
                                    onclick="confirmResetAll()"
                                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm">
                                Reset Semua Preferensi
                            </button>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('model-preferences.store') }}" class="space-y-8">
                        @csrf

                        @foreach($providersData as $data)
                            @php
                                $provider = $data['provider'];
                                $availableModels = $data['available_models'];
                                $modelConfigs = $data['model_configs'];
                                $userPreferredModel = $data['user_preferred_model'];
                                $hasApiKey = $data['has_api_key'];
                                $providerKey = strtolower($provider->name);
                            @endphp

                            <div class="border border-gray-200 rounded-lg p-6">
                                <!-- Provider Header -->
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center">
                                        <x-ai-provider-icon :provider="$provider->name" size="32" class="mr-3" />
                                        <div>
                                            <h4 class="text-lg font-medium text-gray-900">{{ $provider->name }}</h4>
                                            <p class="text-sm text-gray-600">{{ $provider->description }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        @if($hasApiKey)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                                API Key Tersedia
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                </svg>
                                                API Key Diperlukan
                                            </span>
                                        @endif
                                        <a href="{{ route('model-preferences.reset', $providerKey) }}" 
                                           onclick="confirmResetProvider(event, '{{ $provider->name }}', '{{ route('model-preferences.reset', $providerKey) }}')"
                                           class="text-xs text-gray-500 hover:text-gray-700">
                                            Reset
                                        </a>
                                    </div>
                                </div>

                                <!-- Model Selection -->
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                    <!-- Model Selector -->
                                    <div>
                                        <label for="{{ $providerKey }}_model" class="block text-sm font-medium text-gray-700 mb-2">
                                            Model Preferensi
                                        </label>
                                        <select name="{{ $providerKey }}_model" 
                                                id="{{ $providerKey }}_model" 
                                                class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                                onchange="updateModelInfo('{{ $providerKey }}', this.value)"
                                                {{ !$hasApiKey ? 'disabled' : '' }}>
                                            <option value="">Gunakan Default ({{ $provider->getDefaultModel() }})</option>
                                            @foreach($availableModels as $model)
                                                <option value="{{ $model }}" 
                                                        {{ $userPreferredModel === $model ? 'selected' : '' }}>
                                                    {{ $modelConfigs[$model]['display_name'] ?? $model }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if(!$hasApiKey)
                                            <p class="mt-1 text-xs text-red-600">
                                                Atur API key di <a href="{{ route('api-keys.index') }}" class="underline">halaman pengaturan</a> untuk mengaktifkan
                                            </p>
                                        @endif
                                    </div>

                                    <!-- Model Info -->
                                    <div id="{{ $providerKey }}_model_info">
                                        @php
                                            $selectedModel = $userPreferredModel ?: $provider->getDefaultModel();
                                            $selectedConfig = $modelConfigs[$selectedModel] ?? [];
                                        @endphp
                                        
                                        @if($selectedConfig)
                                            <div class="bg-gray-50 rounded-lg p-4">
                                                <h5 class="font-medium text-gray-900 mb-2">
                                                    {{ $selectedConfig['display_name'] ?? $selectedModel }}
                                                </h5>
                                                
                                                @if(!empty($selectedConfig['description']))
                                                    <p class="text-sm text-gray-600 mb-3">
                                                        {{ $selectedConfig['description'] }}
                                                    </p>
                                                @endif

                                                <div class="grid grid-cols-2 gap-3 text-xs">
                                                    @if(isset($selectedConfig['max_tokens']))
                                                        <div>
                                                            <span class="font-medium text-gray-700">Max Tokens:</span>
                                                            <span class="text-gray-600">{{ number_format($selectedConfig['max_tokens']) }}</span>
                                                        </div>
                                                    @endif
                                                    
                                                    @if(isset($selectedConfig['temperature']))
                                                        <div>
                                                            <span class="font-medium text-gray-700">Temperature:</span>
                                                            <span class="text-gray-600">{{ $selectedConfig['temperature'] }}</span>
                                                        </div>
                                                    @endif
                                                </div>

                                                <!-- Capabilities -->
                                                <div class="mt-3 flex flex-wrap gap-1">
                                                    @if($selectedConfig['supports_vision'] ?? false)
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                            👁️ Vision
                                                        </span>
                                                    @endif
                                                    
                                                    @if($selectedConfig['supports_files'] ?? false)
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                            📁 Files
                                                        </span>
                                                    @endif
                                                    
                                                    @if($selectedConfig['supports_streaming'] ?? false)
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                            🔄 Streaming
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Available Models Grid -->
                                <div class="mt-4">
                                    <h5 class="text-sm font-medium text-gray-700 mb-2">Model yang Tersedia:</h5>
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2">
                                        @foreach($availableModels as $model)
                                            @php $config = $modelConfigs[$model] ?? []; @endphp
                                            <div class="bg-gray-50 rounded p-3 text-xs {{ $userPreferredModel === $model ? 'ring-2 ring-indigo-500 bg-indigo-50' : '' }}">
                                                <div class="font-medium text-gray-900">
                                                    {{ $config['display_name'] ?? $model }}
                                                </div>
                                                @if(!empty($config['description']))
                                                    <div class="text-gray-600 mt-1">
                                                        {{ Str::limit($config['description'], 50) }}
                                                    </div>
                                                @endif
                                                <div class="flex mt-2 space-x-1">
                                                    @if($config['supports_vision'] ?? false)
                                                        <span class="px-1 py-0.5 bg-blue-100 text-blue-700 rounded">👁️</span>
                                                    @endif
                                                    @if($config['supports_files'] ?? false)
                                                        <span class="px-1 py-0.5 bg-green-100 text-green-700 rounded">📁</span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button type="submit" 
                                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Simpan Preferensi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Confirm reset all preferences
        async function confirmResetAll() {
            const confirmed = await window.showConfirmation(
                'Yakin ingin mereset semua preferensi model? Semua pilihan model akan dikembalikan ke default.',
                'Reset Semua Preferensi',
                'Ya, Reset Semua',
                'Batal',
                'warning'
            );
            
            if (confirmed) {
                window.location.href = '{{ route('model-preferences.reset') }}';
            }
        }

        // Confirm reset provider preference
        async function confirmResetProvider(event, providerName, resetUrl) {
            event.preventDefault();
            
            const confirmed = await window.showConfirmation(
                `Reset preferensi model untuk ${providerName}? Model akan dikembalikan ke default.`,
                'Reset Preferensi',
                'Ya, Reset',
                'Batal',
                'warning'
            );
            
            if (confirmed) {
                window.location.href = resetUrl;
            }
        }

        // Update model info when selection changes
        function updateModelInfo(providerKey, selectedModel) {
            // Get model configs for this provider (you might want to pass this via data attributes or AJAX)
            fetch(`/model-preferences/models/${providerKey}`)
                .then(response => response.json())
                .then(data => {
                    const modelInfoDiv = document.getElementById(providerKey + '_model_info');
                    
                    if (!selectedModel) {
                        selectedModel = data.default_model;
                    }
                    
                    const modelConfig = data.models.find(m => m.name === selectedModel);
                    
                    if (modelConfig) {
                        let capabilitiesHTML = '';
                        if (modelConfig.supports_vision) {
                            capabilitiesHTML += '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">👁️ Vision</span>';
                        }
                        if (modelConfig.supports_files) {
                            capabilitiesHTML += '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">📁 Files</span>';
                        }
                        if (modelConfig.supports_streaming) {
                            capabilitiesHTML += '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">🔄 Streaming</span>';
                        }
                        
                        modelInfoDiv.innerHTML = `
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h5 class="font-medium text-gray-900 mb-2">${modelConfig.display_name}</h5>
                                ${modelConfig.description ? `<p class="text-sm text-gray-600 mb-3">${modelConfig.description}</p>` : ''}
                                <div class="grid grid-cols-2 gap-3 text-xs">
                                    ${modelConfig.max_tokens ? `<div><span class="font-medium text-gray-700">Max Tokens:</span> <span class="text-gray-600">${modelConfig.max_tokens.toLocaleString()}</span></div>` : ''}
                                </div>
                                ${capabilitiesHTML ? `<div class="mt-3 flex flex-wrap gap-1">${capabilitiesHTML}</div>` : ''}
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error fetching model info:', error);
                });
        }
    </script>
</x-app-layout> 