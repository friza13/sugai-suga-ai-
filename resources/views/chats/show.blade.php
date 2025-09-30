@section('title', $chat->title . ' - SUGAI')

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <!-- Mobile/Desktop sidebar toggle -->
                <button id="sidebar-toggle" class="lg:hidden p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <!-- Desktop sidebar toggle -->
                <button id="desktop-sidebar-toggle" class="hidden lg:block p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $chat->title }}
                </h2>
            </div>
            <div class="flex items-center space-x-2">
                <div class="text-right">
                    <div class="text-sm text-gray-600">
                        {{ $chat->aiProvider->name }}
                    </div>
                    <div class="text-xs text-gray-500">
                        {{ $chat->getModelDisplayName() }}
                        @if($chat->modelSupportsFiles())
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 ml-1">
                                📎 File Support
                            </span>
                        @endif
                        @php
                            $modelConfig = $chat->aiProvider->model_configs[$chat->model] ?? null;
                            $isFree = $modelConfig['is_free_tier'] ?? true;
                        @endphp
                        @if($isFree)
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 ml-1">
                                🆓 Free
                            </span>
                        @else
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 ml-1">
                                💰 Paid
                            </span>
                        @endif
                    </div>
                    @if(isset($modelConfig['pricing_note']))
                        <div class="text-xs text-gray-400 mt-1">
                            {{ $modelConfig['pricing_note'] }}
                        </div>
                    @endif
                </div>
                <x-ai-provider-icon :provider="$chat->aiProvider->name" size="24" />
            </div>
        </div>
    </x-slot>

    <!-- Chat Container - Fixed height that accounts for header -->
    <div class="fixed inset-0 top-16 bg-gray-50">
        <!-- Full width container -->
        <div class="h-full flex relative">
            <!-- Overlay for mobile -->
            <div id="sidebar-overlay" class="fixed inset-0 bg-gray-600 bg-opacity-50 z-20 lg:hidden hidden"></div>
            
            <!-- Sidebar - Chat History -->
            <div id="sidebar" class="fixed lg:relative inset-y-0 left-0 z-30 w-80 lg:w-72 bg-white border-r transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col">
                <!-- Sidebar Header -->
                <div class="p-4 border-b bg-gray-50">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-semibold text-gray-900">Riwayat Chat</h3>
                        <button id="sidebar-close" class="lg:hidden p-1 rounded-md text-gray-500 hover:text-gray-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <a href="{{ route('ai-providers.index') }}" class="block w-full py-2 px-3 bg-indigo-600 hover:bg-indigo-700 text-white text-center rounded-md transition-colors text-sm font-medium">
                        + Chat Baru
                    </a>
                </div>
                
                <!-- Chat List -->
                <div class="flex-1 overflow-y-auto">
                    @foreach($chats as $chatItem)
                        <a href="{{ route('chats.show', $chatItem) }}" 
                           class="block p-4 border-b hover:bg-gray-50 transition-colors {{ $chatItem->id === $chat->id ? 'bg-indigo-50 border-l-4 border-l-indigo-500' : '' }}">
                            <div class="flex items-start justify-between">
                                <div class="flex-1 min-w-0 mr-2">
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $chatItem->title }}</p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $chatItem->updated_at->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }}
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <x-ai-provider-icon :provider="$chatItem->aiProvider->name" size="18" />
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
            
            <!-- Main Chat Area - Full Width -->
            <div class="flex-1 flex flex-col bg-gray-50 min-w-0">
                <!-- Chat Messages -->
                <div id="chat-messages" class="flex-1 overflow-y-auto">
                    <div class="max-w-4xl mx-auto px-4 py-6 space-y-6">
                        @if($messages->isEmpty())
                            <div class="text-center text-gray-500 py-12">
                                <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                    </svg>
                                </div>
                                <p class="text-lg">Belum ada pesan</p>
                                <p class="text-sm text-gray-400 mt-1">Mulai percakapan dengan {{ $chat->aiProvider->name }}</p>
                            </div>
                        @else
                            @foreach($messages as $message)
                                <div class="flex {{ $message->role === 'user' ? 'justify-end' : 'justify-start' }}">
                                    <div class="max-w-3xl {{ $message->role === 'user' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-800' }} rounded-2xl px-6 py-4 shadow-sm border">
                                        <div class="flex items-center mb-2">
                                            <div class="w-6 h-6 rounded-full {{ $message->role === 'user' ? 'bg-indigo-500' : 'bg-gray-200' }} flex items-center justify-center mr-2">
                                                @if($message->role === 'user')
                                                    <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                                    </svg>
                                                @else
                                                    <x-ai-provider-icon :provider="$chat->aiProvider->name" size="12" />
                                                @endif
                                            </div>
                                            <span class="text-sm font-semibold {{ $message->role === 'user' ? 'text-indigo-100' : 'text-gray-900' }}">
                                                {{ $message->role === 'user' ? 'Anda' : $chat->aiProvider->name }}
                                            </span>
                                            <span class="text-xs {{ $message->role === 'user' ? 'text-indigo-200' : 'text-gray-500' }} ml-auto">
                                                {{ $message->created_at->setTimezone('Asia/Jakarta')->format('H:i') }}
                                            </span>
                                        </div>
                                        <div class="message-content">
                                            {!! $message->formatted_content !!}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
                
                <!-- Chat Input - Full Width -->
                <div class="border-t bg-white">
                    <div class="max-w-4xl mx-auto px-4 py-4">
                        <div id="error-message" class="hidden mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg"></div>
                        
                        <!-- File Upload Area -->
                        @if($chat->modelSupportsFiles())
                        <div id="fileUploadArea" class="border-2 border-dashed border-gray-300 rounded-xl p-6 mb-4 hidden hover:border-indigo-400 transition-colors">
                            <div class="text-center">
                                <svg class="mx-auto h-10 w-10 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <p class="mt-2 text-sm text-gray-600 font-medium">Drop file di sini atau klik untuk pilih</p>
                                <p class="text-xs text-gray-500 mt-1">Mendukung gambar, dokumen, dan file multimedia</p>
                            </div>
                            <input id="attachmentInput" type="file" class="hidden" accept="image/*,video/*,audio/*,.pdf,.doc,.docx,.txt,.csv,.json" />
                        </div>
                        @else
                        <div class="mb-4 p-4 bg-yellow-50 rounded-xl border border-yellow-200">
                            <div class="text-center">
                                <svg class="mx-auto h-8 w-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.664-.833-2.464 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                <p class="mt-2 text-sm text-yellow-800 font-medium">{{ $chat->getModelDisplayName() }} tidak mendukung file upload</p>
                                <p class="text-xs text-yellow-600 mt-1">
                                    @if(strtolower($chat->aiProvider->name) === 'chatgpt')
                                        Gunakan model GPT-4o, GPT-4o Mini, atau GPT-4 Turbo untuk upload file
                                    @else
                                        Gunakan teks saja untuk berinteraksi dengan {{ $chat->getModelDisplayName() }}
                                    @endif
                                </p>
                                @if(strtolower($chat->aiProvider->name) === 'chatgpt')
                                <div class="mt-3">
                                    <a href="{{ route('ai-providers.show', $chat->aiProvider->name) }}" 
                                       class="inline-flex items-center px-3 py-1 bg-yellow-600 hover:bg-yellow-700 text-white text-xs rounded-md transition-colors">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        Ubah Model
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        <!-- Selected Files Preview -->
                        @if($chat->modelSupportsFiles())
                        <div id="selectedFilesPreview" class="mb-4 hidden">
                            <div class="text-sm font-medium text-gray-700 mb-2">File yang dipilih:</div>
                            <div id="filesList" class="space-y-2"></div>
                        </div>
                        @endif

                        <!-- Input Form -->
                        <form id="chat-form" class="flex items-end space-x-3">
                            @csrf
                            <div class="flex-1">
                                <div class="relative">
                                    <textarea
                                        id="message-input"
                                        name="content"
                                        class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm resize-none {{ $chat->modelSupportsFiles() ? 'pr-12' : 'pr-4' }} py-3 px-4"
                                        placeholder="Ketik pesan Anda di sini..."
                                        rows="1"
                                        style="min-height: 48px; max-height: 200px;"
                                    ></textarea>
                                    <!-- Attachment button inside textarea - only show if model supports files -->
                                    @if($chat->modelSupportsFiles())
                                    <button type="button" id="attachment-btn" class="absolute right-2 bottom-2 p-2 text-gray-400 hover:text-gray-600 focus:outline-none">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                                        </svg>
                                    </button>
                                    @endif
                                </div>
                            </div>
                            <!-- Send Button -->
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 disabled:bg-gray-400 text-white rounded-xl transition-colors font-medium"
                                id="send-button"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                </svg>
                            </button>
                        </form>
                        
                        <div class="text-xs text-gray-500 text-center mt-3">
                            {{ $chat->aiProvider->name }} dapat melakukan kesalahan. Selalu verifikasi informasi penting.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Chat script loaded');
            
            // Process existing messages on page load
            processExistingMessages();
            
            // Sidebar functionality
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const desktopSidebarToggle = document.getElementById('desktop-sidebar-toggle');
            const sidebarClose = document.getElementById('sidebar-close');
            const sidebarOverlay = document.getElementById('sidebar-overlay');
            
            // Auto-resize textarea
            const messageInput = document.getElementById('message-input');
            messageInput.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = Math.min(this.scrollHeight, 200) + 'px';
            });

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                sidebarOverlay.classList.remove('hidden');
                document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                sidebarOverlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            function toggleDesktopSidebar() {
                sidebar.classList.toggle('-translate-x-full');
            }

            // Event listeners for sidebar
            sidebarToggle?.addEventListener('click', openSidebar);
            desktopSidebarToggle?.addEventListener('click', toggleDesktopSidebar);
            sidebarClose?.addEventListener('click', closeSidebar);
            sidebarOverlay?.addEventListener('click', closeSidebar);
            
            // Chat functionality
            const chatForm = document.getElementById('chat-form');
            const chatMessages = document.getElementById('chat-messages');
            const sendButton = document.getElementById('send-button');
            const errorMessage = document.getElementById('error-message');
            @if($chat->modelSupportsFiles())
            const attachmentBtn = document.getElementById('attachment-btn');
            const attachmentInput = document.getElementById('attachmentInput');
            const fileUploadArea = document.getElementById('fileUploadArea');
            const selectedFilesPreview = document.getElementById('selectedFilesPreview');
            const filesList = document.getElementById('filesList');
            @endif
            
            let selectedFiles = [];
            
            // Function to format time consistently
            function formatTime() {
                const now = new Date();
                return now.toLocaleTimeString('id-ID', {
                    hour: '2-digit', 
                    minute: '2-digit', 
                    hour12: false,
                    timeZone: 'Asia/Jakarta'
                });
            }
            
            // Function to show error message
            function showError(message) {
                // Check if message contains HTML (action buttons)
                if (typeof message === 'string' && (message.includes('<a ') || message.includes('<button '))) {
                    errorMessage.innerHTML = message;
                } else {
                    errorMessage.textContent = message;
                }
                errorMessage.classList.remove('hidden');
                
                // Auto hide after 10 seconds for user-friendly errors, 7 seconds for others
                const hideDelay = message.length > 200 ? 10000 : 7000;
                setTimeout(() => {
                    errorMessage.classList.add('hidden');
                }, hideDelay);
            }
            
            // Scroll to bottom of chat
            function scrollToBottom() {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
            
            // Initially scroll to bottom
            scrollToBottom();
            
            @if($chat->modelSupportsFiles())
            // File upload handlers (only for providers that support files)
            attachmentBtn.addEventListener('click', function() {
                fileUploadArea.classList.toggle('hidden');
                if (!fileUploadArea.classList.contains('hidden')) {
                    fileUploadArea.addEventListener('click', () => attachmentInput.click());
                }
            });
            
            // Drag and drop handlers
            fileUploadArea.addEventListener('dragover', (e) => {
                e.preventDefault();
                fileUploadArea.classList.add('border-indigo-400', 'bg-indigo-50');
            });

            fileUploadArea.addEventListener('dragleave', (e) => {
                e.preventDefault();
                fileUploadArea.classList.remove('border-indigo-400', 'bg-indigo-50');
            });

            fileUploadArea.addEventListener('drop', (e) => {
                e.preventDefault();
                fileUploadArea.classList.remove('border-indigo-400', 'bg-indigo-50');
                
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    handleFileSelect(files[0]);
                }
            });

            // File input change handler
            attachmentInput.addEventListener('change', (e) => {
                if (e.target.files.length > 0) {
                    handleFileSelect(e.target.files[0]);
                }
            });
            @endif
            
            @if($chat->modelSupportsFiles())
            // Handle file selection
            function handleFileSelect(file) {
                // Upload file immediately
                uploadFile(file);
            }
            
            // Upload file function
            function uploadFile(file) {
                const formData = new FormData();
                formData.append('file', file);
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

                fetch('{{ route("file-uploads.upload") }}', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        selectedFiles.push(data.file);
                        updateFilesList();
                        fileUploadArea.classList.add('hidden');
                    } else {
                        showError(data.message || 'Upload gagal');
                    }
                })
                .catch(error => {
                    console.error('Upload error:', error);
                    showError('Upload gagal: ' + error.message);
                });
            }
            
            // Update files list display
            function updateFilesList() {
                if (selectedFiles.length > 0) {
                    selectedFilesPreview.classList.remove('hidden');
                    filesList.innerHTML = '';
                    
                    selectedFiles.forEach((file, index) => {
                        const fileItem = document.createElement('div');
                        fileItem.className = 'flex items-center justify-between p-3 bg-gray-50 rounded-lg border';
                        fileItem.innerHTML = `
                            <div class="flex items-center">
                                <span class="text-sm font-medium">${file.original_name}</span>
                                <span class="text-xs text-gray-500 ml-2">(${file.file_type})</span>
                            </div>
                            <button onclick="removeFile(${index})" class="text-red-600 hover:text-red-800 text-sm p-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        `;
                        filesList.appendChild(fileItem);
                    });
                } else {
                    selectedFilesPreview.classList.add('hidden');
                }
            }
            
            // Remove file function
            window.removeFile = function(index) {
                selectedFiles.splice(index, 1);
                updateFilesList();
            }
            @endif
            
            // Handle form submission
            chatForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                console.log('Form submitted');
                
                const message = messageInput.value.trim();
                @if($chat->modelSupportsFiles())
                if (!message && selectedFiles.length === 0) {
                    showError('Pesan atau file harus diisi');
                    return;
                }
                @else
                if (!message) {
                    showError('Pesan harus diisi');
                    return;
                }
                @endif
                
                console.log('Sending message:', message);
                @if($chat->modelSupportsFiles())
                console.log('Selected files:', selectedFiles);
                @endif
                
                // Hide any previous error
                errorMessage.classList.add('hidden');
                
                // Disable form while sending
                messageInput.disabled = true;
                sendButton.disabled = true;
                sendButton.innerHTML = `
                    <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                `;
                
                // Add user message to chat immediately
                const userMessageDiv = document.createElement('div');
                userMessageDiv.className = 'flex justify-end';
                
                let attachmentHtml = '';
                @if($chat->modelSupportsFiles())
                if (selectedFiles.length > 0) {
                    attachmentHtml = '<div class="mt-2 text-xs text-indigo-200">📎 ' + selectedFiles.length + ' file dilampirkan</div>';
                }
                @endif
                
                userMessageDiv.innerHTML = `
                    <div class="max-w-3xl bg-indigo-600 text-white rounded-2xl px-6 py-4 shadow-sm border">
                        <div class="flex items-center mb-2">
                            <div class="w-6 h-6 rounded-full bg-indigo-500 flex items-center justify-center mr-2">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                </svg>
                            </div>
                            <span class="text-sm font-semibold text-indigo-100">Anda</span>
                            <span class="text-xs text-indigo-200 ml-auto">${formatTime()}</span>
                        </div>
                        <div class="message-content">${message.replace(/\n/g, '<br>')}</div>
                        ${attachmentHtml}
                    </div>
                `;
                
                const messagesContainer = chatMessages.querySelector('.max-w-4xl');
                messagesContainer.appendChild(userMessageDiv);
                scrollToBottom();
                
                // Clear input and files
                messageInput.value = '';
                messageInput.style.height = 'auto';
                @if($chat->modelSupportsFiles())
                const fileIds = selectedFiles.map(f => f.id);
                selectedFiles = [];
                updateFilesList();
                @else
                const fileIds = [];
                @endif
                
                // Add typing indicator
                const typingIndicator = document.createElement('div');
                typingIndicator.className = 'flex justify-start';
                typingIndicator.innerHTML = `
                    <div class="max-w-3xl bg-white text-gray-800 rounded-2xl px-6 py-4 shadow-sm border">
                        <div class="flex items-center mb-2">
                            <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center mr-2">
                                <x-ai-provider-icon provider="{{ $chat->aiProvider->name }}" size="12" />
                            </div>
                            <span class="text-sm font-semibold text-gray-900">{{ $chat->aiProvider->name }}</span>
                        </div>
                        <div class="typing-indicator">
                            <span></span><span></span><span></span>
                        </div>
                    </div>
                `;
                messagesContainer.appendChild(typingIndicator);
                scrollToBottom();
                
                try {
                    console.log('Making API request to:', '{{ route('messages.store', $chat) }}');
                    
                    // Send message to server
                    const response = await fetch('{{ route('messages.store', $chat) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ 
                            content: message,
                            file_ids: fileIds
                        })
                    });
                    
                    console.log('Response status:', response.status);
                    
                    // Remove typing indicator
                    if (typingIndicator.parentNode) {
                        messagesContainer.removeChild(typingIndicator);
                    }
                    
                    if (response.ok) {
                        const data = await response.json();
                        console.log('Response data:', data);
                        
                        // Add AI response to chat
                        const aiMessageDiv = document.createElement('div');
                        aiMessageDiv.className = 'flex justify-start';
                        
                        aiMessageDiv.innerHTML = `
                            <div class="max-w-3xl bg-white text-gray-800 rounded-2xl px-6 py-4 shadow-sm border">
                                <div class="flex items-center mb-2">
                                    <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center mr-2">
                                        <x-ai-provider-icon provider="{{ $chat->aiProvider->name }}" size="12" />
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900">{{ $chat->aiProvider->name }}</span>
                                    <span class="text-xs text-gray-500 ml-auto">${formatTime()}</span>
                                </div>
                                <div class="message-content">${formatAiContent(data.message.content)}</div>
                            </div>
                        `;
                        messagesContainer.appendChild(aiMessageDiv);
                    } else {
                        const errorData = await response.json();
                        console.error('Error response:', errorData);
                        
                        // Show error message
                        const errorDiv = document.createElement('div');
                        errorDiv.className = 'flex justify-start';
                        errorDiv.innerHTML = `
                            <div class="max-w-3xl bg-red-50 text-red-800 rounded-2xl px-6 py-4 shadow-sm border border-red-200">
                                <div class="text-sm mb-2 font-semibold">Error</div>
                                <div class="message-content">${errorData.error || 'Terjadi kesalahan saat menghubungi AI'}</div>
                            </div>
                        `;
                        messagesContainer.appendChild(errorDiv);
                        showError(errorData.error || 'Terjadi kesalahan saat menghubungi AI');
                    }
                } catch (error) {
                    console.error('Network error:', error);
                    
                    // Remove typing indicator
                    if (typingIndicator.parentNode) {
                        messagesContainer.removeChild(typingIndicator);
                    }
                    
                    // Show error message
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'flex justify-start';
                    errorDiv.innerHTML = `
                        <div class="max-w-3xl bg-red-50 text-red-800 rounded-2xl px-6 py-4 shadow-sm border border-red-200">
                            <div class="text-sm mb-2 font-semibold">Error</div>
                            <div class="message-content">Terjadi kesalahan jaringan: ${error.message}</div>
                        </div>
                    `;
                    messagesContainer.appendChild(errorDiv);
                    showError('Terjadi kesalahan jaringan: ' + error.message);
                } finally {
                    // Re-enable form
                    messageInput.disabled = false;
                    sendButton.disabled = false;
                    sendButton.innerHTML = `
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                    `;
                    messageInput.focus();
                    scrollToBottom();
                }
            });
            
            // Allow sending with Enter key (but Shift+Enter for new line)
            messageInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    chatForm.dispatchEvent(new Event('submit'));
                }
            });
        });

        // Fungsi untuk copy code
        function copyCode(codeId) {
            const codeElement = document.getElementById(codeId);
            const copyBtn = codeElement.closest('.code-block-container').querySelector('.copy-btn');
            
            if (codeElement) {
                const text = codeElement.textContent;
                
                // Try to use the Clipboard API
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(text).then(() => {
                        showCopySuccess(copyBtn);
                    }).catch(() => {
                        fallbackCopyText(text, copyBtn);
                    });
                } else {
                    fallbackCopyText(text, copyBtn);
                }
            }
        }

        // Fallback copy method
        function fallbackCopyText(text, copyBtn) {
            const textArea = document.createElement('textarea');
            textArea.value = text;
            textArea.style.position = 'fixed';
            textArea.style.opacity = '0';
            textArea.style.left = '-9999px';
            document.body.appendChild(textArea);
            textArea.select();
            textArea.setSelectionRange(0, 99999);
            
            try {
                document.execCommand('copy');
                showCopySuccess(copyBtn);
            } catch (err) {
                console.error('Copy failed:', err);
                // Show error feedback
                copyBtn.innerHTML = '<svg class="copy-svg w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>Gagal';
                copyBtn.style.backgroundColor = '#dc2626';
                
                setTimeout(() => {
                    copyBtn.innerHTML = '<svg class="copy-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>Copy';
                    copyBtn.style.backgroundColor = '';
                    copyBtn.classList.remove('copied');
                }, 2000);
            }
            
            document.body.removeChild(textArea);
        }
        
        // Show copy success feedback
        function showCopySuccess(copyBtn) {
            const originalHTML = copyBtn.innerHTML;
            copyBtn.innerHTML = '<svg class="copy-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Disalin!';
            copyBtn.classList.add('copied');
            
            setTimeout(() => {
                copyBtn.innerHTML = '<svg class="copy-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>Copy';
                copyBtn.classList.remove('copied');
            }, 2000);
        }

        // Process existing messages to apply formatting
        function processExistingMessages() {
            const existingMessages = document.querySelectorAll('.message-content');
            existingMessages.forEach(function(messageElement) {
                // Skip if already processed (has code-block-container)
                if (messageElement.querySelector('.code-block-container')) {
                    return;
                }
                
                // Get the current content
                const currentContent = messageElement.innerHTML;
                
                // Re-format the content using the same function as new messages
                const formattedContent = formatAiContent(currentContent);
                
                // Update the element
                messageElement.innerHTML = formattedContent;
            });
        }

        // Format AI message content function
        function formatAiContent(content) {
            // If content already contains formatted code blocks, return as is
            if (content.includes('code-block-container') || content.includes('table-container')) {
                return content;
            }
            
            let codeBlockCounter = 0;
            const codeBlocks = {};
            
            // Handle plain text content that needs formatting
            // First, decode HTML entities if present
            const tempElement = document.createElement('div');
            tempElement.innerHTML = content;
            const decodedContent = tempElement.textContent || tempElement.innerText || content;
            
            // Use decoded content for processing
            let processedContent = decodedContent;
            
            // LANGKAH 1: Ekstrak dan lindungi code blocks dengan placeholder
            processedContent = processedContent.replace(/```\s*(\w+)?\s*\n?([\s\S]*?)\n?```/g, function(match, language, code) {
                codeBlockCounter++;
                language = language || 'text';
                code = code.trim();
                const codeId = 'code-' + Math.random().toString(36).substr(2, 9);
                const placeholder = `[[CODE_BLOCK_${codeBlockCounter}]]`;
                
                codeBlocks[placeholder] = `<div class="code-block-container">
                    <div class="code-header">
                        <span class="code-language">${codeBlockCounter}. ${language.charAt(0).toUpperCase() + language.slice(1)}</span>
                        <div class="code-actions">
                            <button onclick="copyCode('${codeId}')" class="copy-btn" title="Salin kode">
                                <svg class="copy-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                                Copy
                            </button>
                        </div>
                    </div>
                    <pre class="code-content"><code id="${codeId}">${code.replace(/</g, '&lt;').replace(/>/g, '&gt;')}</code></pre>
                </div>`;
                
                return placeholder;
            });

            // LANGKAH 2: Proses formatting lainnya hanya jika belum ada HTML formatting
            if (!processedContent.includes('<strong>') && !processedContent.includes('<code class="inline-code">')) {
                // Handle inline code
                processedContent = processedContent.replace(/`([^`]+)`/g, '<code class="inline-code">$1</code>');

                // Handle bold text
                processedContent = processedContent.replace(/\*\*([^*]+)\*\*/g, '<strong class="font-semibold text-gray-900">$1</strong>');
            }

            // LANGKAH 3: Restore code blocks dari placeholder
            for (const [placeholder, codeBlockHtml] of Object.entries(codeBlocks)) {
                processedContent = processedContent.replace(placeholder, codeBlockHtml);
            }

            // TERAKHIR: Handle line breaks - hindari merusak HTML tags, dan hanya jika belum ada <br>
            if (!processedContent.includes('<br>')) {
                processedContent = processedContent.replace(/\n(?![^<]*>)/g, '<br>');
            }

            return processedContent;
        }
    </script>
    
    <style>
        /* Fixed layout adjustments */
        body {
            overflow: hidden;
        }
        
        /* Smooth transitions for sidebar */
        #sidebar {
            transition: transform 0.3s ease-in-out;
        }
        
        /* Auto-growing textarea */
        #message-input {
            resize: none;
            overflow-y: hidden;
            transition: height 0.1s ease;
        }
        
        /* Typing indicator */
        .typing-indicator {
            display: flex;
            align-items: center;
        }
        
        .typing-indicator span {
            height: 8px;
            width: 8px;
            background-color: #888;
            border-radius: 50%;
            display: inline-block;
            margin: 0 2px;
            opacity: 0.6;
            animation: pulse 1.5s infinite ease-in-out;
        }
        
        .typing-indicator span:nth-child(2) {
            animation-delay: 0.2s;
        }
        
        .typing-indicator span:nth-child(3) {
            animation-delay: 0.4s;
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 0.6;
            }
            50% {
                transform: scale(1.2);
                opacity: 1;
            }
        }
        
        /* Loading spinner animation */
        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
        
        .animate-spin {
            animation: spin 1s linear infinite;
        }
        
        /* Message Content Styling */
        .message-content {
            line-height: 1.6;
            word-wrap: break-word;
        }
        
        .message-content h1, 
        .message-content h2, 
        .message-content h3, 
        .message-content h4 {
            font-weight: 600;
            color: #1f2937;
            margin: 1rem 0 0.5rem 0;
        }
        
        .message-content h1 { font-size: 1.5rem; }
        .message-content h2 { font-size: 1.25rem; }
        .message-content h3 { font-size: 1.125rem; }
        .message-content h4 { font-size: 1rem; }
        
        .message-content p {
            margin: 0.5rem 0;
        }
        
        .message-content ul, 
        .message-content ol {
            margin: 0.5rem 0;
            padding-left: 1.5rem;
        }
        
        .message-content li {
            margin: 0.25rem 0;
        }
        
        /* Code block styling */
        .code-block-container {
            font-family: 'Fira Code', 'Monaco', 'Menlo', 'Ubuntu Mono', 'Courier New', monospace;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 4px 12px -3px rgba(0, 0, 0, 0.15);
            margin: 1rem 0;
            border: 1px solid #2d3748;
            background: #1a202c;
            max-width: 100%;
            position: relative;
        }
        
        .code-header {
            background: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
            padding: 0.5rem 1rem;
            border-bottom: 1px solid #4a5568;
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 2.5rem;
        }
        
        .code-language {
            color: #e2e8f0;
            font-weight: 500;
            font-size: 0.875rem;
            text-transform: capitalize;
            font-family: 'Fira Code', monospace;
            display: flex;
            align-items: center;
        }
        
        .code-actions {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }
        
        .code-content {
            background-color: #1a202c;
            color: #e2e8f0;
            margin: 0;
            padding: 1rem;
            white-space: pre;
            overflow-x: auto;
            font-size: 0.875rem;
            line-height: 1.6;
            font-family: 'Fira Code', 'Monaco', 'Menlo', 'Ubuntu Mono', 'Courier New', monospace;
            border: none;
            border-radius: 0;
            min-height: 3rem;
            display: block;
            width: 100%;
            box-sizing: border-box;
            font-weight: 400;
        }
        
        .code-content code {
            background: none;
            padding: 0;
            color: inherit;
            font-size: inherit;
            font-family: inherit;
            white-space: pre;
            display: block;
            line-height: inherit;
        }
        
        /* Enhanced syntax highlighting - mirip VS Code Dark */
        .code-content .keyword { color: #569cd6; font-weight: 500; }
        .code-content .string { color: #ce9178; }
        .code-content .comment { color: #6a9955; font-style: italic; }
        .code-content .function { color: #dcdcaa; font-weight: 500; }
        .code-content .number { color: #b5cea8; }
        .code-content .operator { color: #d4d4d4; }
        .code-content .variable { color: #9cdcfe; }
        .code-content .type { color: #4ec9b0; font-weight: 500; }
        .code-content .punctuation { color: #d4d4d4; }
        
        .copy-btn, .edit-btn {
            background-color: #4a5568;
            color: #e2e8f0;
            border: 1px solid #718096;
            padding: 0.375rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.375rem;
            min-width: auto;
            justify-content: center;
            height: auto;
            min-height: 2rem;
            white-space: nowrap;
            box-sizing: border-box;
        }
        
        .copy-btn:hover, .edit-btn:hover {
            background-color: #718096;
            border-color: #a0aec0;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
        }
        
        .copy-btn.copied {
            background-color: #38a169;
            border-color: #48bb78;
            color: white;
        }
        
        .copy-btn svg, .edit-btn svg, .copy-svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }
        
        .inline-code {
            font-family: 'Fira Code', 'Monaco', 'Menlo', 'Ubuntu Mono', 'Courier New', monospace;
            background-color: #f1f5f9;
            color: #e53e3e;
            padding: 0.25rem 0.5rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            font-weight: 500;
            border: 1px solid #e2e8f0;
        }
        
        /* Dark theme code styles for AI responses */
        .bg-white .inline-code {
            background-color: #2d3748;
            color: #e53e3e;
            border-color: #4a5568;
        }
        
        /* Table styling */
        .table-container {
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            border-radius: 0.5rem;
            overflow: hidden;
            margin: 1rem 0;
        }
        
        .table-container table {
            font-size: 0.875rem;
            width: 100%;
        }
        
        .table-container th {
            background-color: #f9fafb;
            font-weight: 600;
            padding: 0.75rem;
            text-align: left;
        }
        
        .table-container td {
            word-wrap: break-word;
            max-width: 200px;
            padding: 0.75rem;
            border-top: 1px solid #e5e7eb;
        }
        
        /* Numbered and bullet items */
        .numbered-item, 
        .bullet-item, 
        .sub-bullet-item,
        .simple-numbered-item,
        .simple-bullet-item {
            margin: 0.75rem 0;
        }
        
        .numbered-item h4 {
            margin: 0;
            font-size: 0.95rem;
        }

        .simple-numbered-item,
        .simple-bullet-item {
            margin: 0.5rem 0;
        }
        
        /* Scrollbar styling for webkit browsers */
        .overflow-y-auto::-webkit-scrollbar {
            width: 6px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        /* Mobile responsiveness */
        @media (max-width: 1024px) {
            /* Sidebar adjustments for tablets */
            #sidebar {
                width: 20rem;
            }
        }
        
        @media (max-width: 768px) {
            /* Mobile adjustments */
            body {
                overflow: auto;
            }
            
            .fixed.inset-0.top-16 {
                position: relative;
                top: auto;
                inset: auto;
                height: calc(100vh - 4rem);
            }
            
            .max-w-4xl {
                max-width: 100%;
                padding-left: 1rem;
                padding-right: 1rem;
            }
            
            .max-w-3xl {
                max-width: 100%;
            }
            
            .table-container {
                font-size: 0.75rem;
            }
            
            .code-content {
                font-size: 0.75rem;
                padding: 0.75rem;
                line-height: 1.4;
            }
            
            .code-header {
                padding: 0.375rem 0.75rem;
                min-height: 2rem;
            }
            
            .code-language {
                font-size: 0.75rem;
            }
            
            .copy-btn, .edit-btn {
                padding: 0.25rem 0.5rem;
                font-size: 0.625rem;
                min-height: 1.75rem;
            }
            
            .copy-btn svg, .edit-btn svg, .copy-svg {
                width: 0.75rem;
                height: 0.75rem;
            }
            
            .code-block-container {
                margin: 0.75rem 0;
                border-radius: 0.5rem;
                box-shadow: 0 2px 8px -2px rgba(0, 0, 0, 0.15);
            }
            
            .inline-code {
                font-size: 0.75rem;
                padding: 0.125rem 0.375rem;
            }
            
            /* Adjust message bubbles for mobile */
            .max-w-3xl {
                padding-left: 1rem;
                padding-right: 1rem;
                padding-top: 1rem;
                padding-bottom: 1rem;
            }
            
            /* Make input area more mobile-friendly */
            #message-input {
                min-height: 44px;
            }
        }
        
        /* High contrast mode support */
        @media (prefers-contrast: high) {
            .code-block-container {
                border: 2px solid #000;
            }
            
            .inline-code {
                border: 1px solid #000;
            }
        }
        
        /* Reduced motion support */
        @media (prefers-reduced-motion: reduce) {
            .typing-indicator span {
                animation: none;
            }
            
            .animate-spin {
                animation: none;
            }
            
            #sidebar {
                transition: none;
            }
        }
    </style>
</x-app-layout> 
