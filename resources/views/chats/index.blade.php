<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Chat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-medium">Riwayat Chat</h3>
                        <a href="{{ route('ai-providers.index') }}" class="py-2 px-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md transition-colors">
                            Chat Baru
                        </a>
                    </div>
                    
                    @if($chats->isEmpty())
                        <div class="bg-gray-50 rounded-lg p-8 text-center">
                            <p class="text-gray-600 mb-4">Anda belum memiliki riwayat chat</p>
                            <a href="{{ route('ai-providers.index') }}" class="py-2 px-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md transition-colors inline-block">
                                Mulai Chat Baru
                            </a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                                        <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Provider</th>
                                        <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                        <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($chats as $chat)
                                        <tr>
                                            <td class="py-4 px-4 text-sm">
                                                <a href="{{ route('chats.show', $chat) }}" class="text-indigo-600 hover:underline">
                                                    {{ $chat->title }}
                                                </a>
                                            </td>
                                            <td class="py-4 px-4 text-sm">
                                                <div class="flex items-center">
                                                    <x-ai-provider-icon :provider="$chat->aiProvider->name" size="24" class="mr-2" />
                                                    {{ $chat->aiProvider->name }}
                                                </div>
                                            </td>
                                            <td class="py-4 px-4 text-sm text-gray-500">
                                                {{ $chat->updated_at->setTimezone('Asia/Jakarta')->format('d M Y H:i') }}
                                            </td>
                                            <td class="py-4 px-4 text-sm">
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('chats.show', $chat) }}" class="text-indigo-600 hover:text-indigo-900">Lihat</a>
                                                    <form action="{{ route('chats.destroy', $chat) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" onclick="confirmDelete(this.form, '{{ $chat->title }}')" class="text-red-600 hover:text-red-900">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
async function confirmDelete(form, chatTitle) {
    const confirmed = await window.showConfirmation(
        `Yakin ingin menghapus chat "${chatTitle}"? Tindakan ini tidak dapat dibatalkan.`,
        'Hapus Chat',
        'Ya, Hapus',
        'Batal'
    );
    
    if (confirmed) {
        form.submit();
    }
}
</script> 