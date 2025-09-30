<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pilih Provider AI') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-6">Pilih Provider AI untuk Memulai Chat</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($providers as $provider)
                            <div class="border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-all">
                                <div class="h-32 bg-gray-100 flex items-center justify-center p-4">
                                    <x-ai-provider-icon :provider="$provider->name" size="64" />
                                </div>
                                
                                <div class="p-4">
                                    <h3 class="font-semibold text-lg mb-2">{{ $provider->name }}</h3>
                                    <p class="text-sm text-gray-600 mb-4">{{ $provider->description }}</p>
                                    
                                    <a href="{{ route('ai-providers.select', $provider->id) }}" 
                                       class="block w-full py-2 px-4 bg-indigo-600 hover:bg-indigo-700 text-white text-center rounded-md transition-colors">
                                        Pilih Provider
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 