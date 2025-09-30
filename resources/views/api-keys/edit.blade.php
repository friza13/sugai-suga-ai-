<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pengaturan API Key') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('message'))
                        <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mb-6" role="alert">
                            <p>{{ session('message') }}</p>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    <h3 class="text-lg font-medium mb-6">
                        @if($provider)
                            Masukkan API Key untuk {{ $provider->name }}
                        @else
                            Kelola API Key
                        @endif
                    </h3>
                    
                    <form action="{{ route('api-keys.update') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        @if($provider)
                            <input type="hidden" name="provider_id" value="{{ $provider->id }}">
                        @endif
                        
                        <div class="space-y-6">
                            <!-- DeepSeek API Key -->
                            <div class="bg-gray-50 p-4 rounded-lg {{ $provider && strtolower($provider->name) != 'deepseek' ? 'opacity-50' : '' }}">
                                <label for="deepseek_api_key" class="block font-medium text-gray-700 mb-2">DeepSeek API Key</label>
                                <input type="password" 
                                    name="deepseek_api_key" 
                                    id="deepseek_api_key" 
                                    value="{{ old('deepseek_api_key', $user->deepseek_api_key) }}" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    {{ $provider && strtolower($provider->name) != 'deepseek' ? 'disabled' : '' }}>
                                <p class="text-sm text-gray-500 mt-1">Dapatkan API key dari <a href="https://platform.deepseek.com/" target="_blank" class="text-blue-600 hover:underline">DeepSeek Platform</a></p>
                            </div>
                            
                            <!-- ChatGPT API Key -->
                            <div class="bg-gray-50 p-4 rounded-lg {{ $provider && strtolower($provider->name) != 'chatgpt' ? 'opacity-50' : '' }}">
                                <label for="chatgpt_api_key" class="block font-medium text-gray-700 mb-2">ChatGPT API Key</label>
                                <input type="password" 
                                    name="chatgpt_api_key" 
                                    id="chatgpt_api_key" 
                                    value="{{ old('chatgpt_api_key', $user->chatgpt_api_key) }}" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    {{ $provider && strtolower($provider->name) != 'chatgpt' ? 'disabled' : '' }}>
                                <p class="text-sm text-gray-500 mt-1">Dapatkan API key dari <a href="https://platform.openai.com/api-keys" target="_blank" class="text-blue-600 hover:underline">OpenAI Platform</a></p>
                            </div>
                            
                            <!-- Gemini API Key -->
                            <div class="bg-gray-50 p-4 rounded-lg {{ $provider && strtolower($provider->name) != 'gemini' ? 'opacity-50' : '' }}">
                                <label for="gemini_api_key" class="block font-medium text-gray-700 mb-2">Gemini API Key</label>
                                <input type="password" 
                                    name="gemini_api_key" 
                                    id="gemini_api_key" 
                                    value="{{ old('gemini_api_key', $user->gemini_api_key) }}" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    {{ $provider && strtolower($provider->name) != 'gemini' ? 'disabled' : '' }}>
                                <p class="text-sm text-gray-500 mt-1">Dapatkan API key dari <a href="https://makersuite.google.com/app/apikey" target="_blank" class="text-blue-600 hover:underline">Google AI Studio</a></p>
                            </div>
                        </div>
                        
                        <div class="flex justify-end">
                            <button type="submit" class="py-2 px-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md transition-colors">
                                Simpan API Key
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 