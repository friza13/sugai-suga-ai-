<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <x-ai-provider-icon :provider="$provider->name" size="32" class="mr-3" />
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $provider->name }}
                </h2>
                <p class="text-sm text-gray-600">{{ $provider->description }}</p>
            </div>
        </div>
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
                        <a href="{{ route('ai-providers.index') }}" 
                           class="inline-flex items-center text-indigo-600 hover:text-indigo-800 text-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            Kembali ke Daftar Provider
                        </a>
                    </div>

                    <!-- Provider Info -->
                    <div class="mb-8">
                        <div class="flex items-center mb-4">
                            <x-ai-provider-icon :provider="$provider->name" size="64" class="mr-4" />
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900">{{ $provider->name }}</h3>
                                <p class="text-gray-600 mt-1">{{ $provider->description }}</p>
                                <p class="text-sm text-gray-500 mt-2">
                                    {{ count($availableModels) }} model tersedia
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Create Chat Form -->
                    <form action="{{ route('ai-providers.create-chat', strtolower($provider->name)) }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Chat Title -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                Judul Chat (Opsional)
                            </label>
                            <input type="text" 
                                   id="title" 
                                   name="title" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                   placeholder="Chat Baru dengan {{ $provider->name }}"
                                   value="{{ old('title') }}">
                        </div>

                        <!-- Model Selection -->
                        <div>
                            <label for="selected_model" class="block text-sm font-medium text-gray-700 mb-2">
                                Pilih Model AI
                            </label>
                            <select id="selected_model" 
                                    name="selected_model" 
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                <option value="">Gunakan Model Preferensi ({{ $userPreferredModel }})</option>
                                @foreach($availableModels as $model)
                                    @php $config = $modelConfigs[$model] ?? []; @endphp
                                    <option value="{{ $model }}" {{ old('selected_model') == $model ? 'selected' : '' }}>
                                        {{ $config['display_name'] ?? $model }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">
                                Jika tidak dipilih, akan menggunakan model preferensi Anda: <strong>{{ $userPreferredModel }}</strong>
                            </p>
                        </div>

                        <!-- Model Info Display -->
                        <div id="model-info" class="hidden bg-gray-50 rounded-lg p-4">
                            <h4 class="font-medium text-gray-900 mb-2">Informasi Model</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                <div>
                                    <span class="font-medium text-gray-700">Nama:</span>
                                    <span id="model-display-name" class="text-gray-900"></span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-700">Max Token:</span>
                                    <span id="model-max-tokens" class="text-gray-900"></span>
                                </div>
                                <div class="md:col-span-2">
                                    <span class="font-medium text-gray-700">Deskripsi:</span>
                                    <span id="model-description" class="text-gray-900"></span>
                                </div>
                                <div class="md:col-span-2">
                                    <span class="font-medium text-gray-700">Kemampuan:</span>
                                    <div id="model-capabilities" class="flex mt-1 space-x-2"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Available Models List -->
                        <div class="border rounded-lg p-4">
                            <h4 class="font-medium text-gray-900 mb-3">Model yang Tersedia</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @foreach($availableModels as $model)
                                    @php $config = $modelConfigs[$model] ?? []; @endphp
                                    <div class="border rounded p-3 hover:bg-gray-50 cursor-pointer" onclick="selectModel('{{ $model }}')">
                                        <div class="font-medium text-gray-900">
                                            {{ $config['display_name'] ?? $model }}
                                        </div>
                                        <div class="text-sm text-gray-600 mt-1">
                                            {{ $config['description'] ?? 'Model AI untuk berbagai kebutuhan' }}
                                        </div>
                                        <div class="flex mt-2 space-x-1">
                                            @if($config['supports_vision'] ?? false)
                                                <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs">👁️ Vision</span>
                                            @endif
                                            @if($config['supports_files'] ?? false)
                                                <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">📁 Files</span>
                                            @endif
                                            @if($config['supports_streaming'] ?? false)
                                                <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded text-xs">⚡ Streaming</span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            Max: {{ number_format($config['max_tokens'] ?? 0) }} token
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex space-x-4">
                            <button type="submit" 
                                    class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-3 px-6 rounded-md transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                <div class="flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                    </svg>
                                    Mulai Chat Baru
                                </div>
                            </button>
                            <a href="{{ route('model-preferences.index') }}" 
                               class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-3 px-6 rounded-md transition-colors focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                                Atur Preferensi Model
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Model configurations from PHP
        const modelConfigs = @json($modelConfigs);
        
        // Function to select model
        function selectModel(modelName) {
            const selectElement = document.getElementById('selected_model');
            selectElement.value = modelName;
            updateModelInfo(modelName);
        }
        
        // Function to update model info display
        function updateModelInfo(modelName) {
            const infoDiv = document.getElementById('model-info');
            
            if (!modelName) {
                infoDiv.classList.add('hidden');
                return;
            }
            
            const config = modelConfigs[modelName] || {};
            
            document.getElementById('model-display-name').textContent = config.display_name || modelName;
            document.getElementById('model-max-tokens').textContent = config.max_tokens ? 
                new Intl.NumberFormat().format(config.max_tokens) + ' token' : 'Tidak tersedia';
            document.getElementById('model-description').textContent = config.description || 'Tidak ada deskripsi';
            
            // Update capabilities
            const capabilitiesDiv = document.getElementById('model-capabilities');
            capabilitiesDiv.innerHTML = '';
            
            if (config.supports_vision) {
                capabilitiesDiv.innerHTML += '<span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs">👁️ Vision</span>';
            }
            if (config.supports_files) {
                capabilitiesDiv.innerHTML += '<span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">📁 Files</span>';
            }
            if (config.supports_streaming) {
                capabilitiesDiv.innerHTML += '<span class="px-2 py-1 bg-purple-100 text-purple-700 rounded text-xs">⚡ Streaming</span>';
            }
            
            if (!config.supports_vision && !config.supports_files && !config.supports_streaming) {
                capabilitiesDiv.innerHTML = '<span class="text-gray-500 text-xs">Chat teks standar</span>';
            }
            
            infoDiv.classList.remove('hidden');
        }
        
        // Listen for model selection changes
        document.getElementById('selected_model').addEventListener('change', function() {
            updateModelInfo(this.value);
        });
        
        // Show info for user preferred model on load
        const userPreferredModel = '{{ $userPreferredModel }}';
        if (userPreferredModel) {
            updateModelInfo(userPreferredModel);
        }
    </script>
</x-app-layout> 