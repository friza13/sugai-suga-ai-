<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen File') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Upload Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">Upload File Baru</h3>
                    
                    <!-- File Upload Area -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center" id="dropZone">
                        <div class="space-y-4">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div>
                                <p class="text-sm text-gray-600">
                                    <button type="button" class="font-medium text-indigo-600 hover:text-indigo-500" onclick="document.getElementById('fileInput').click()">
                                        Klik untuk upload
                                    </button>
                                    atau drag & drop file ke sini
                                </p>
                                <p class="text-xs text-gray-500 mt-2">
                                    PNG, JPG, GIF, WebP, PDF, DOC, MP3, MP4 hingga 100MB
                                </p>
                                <div class="mt-2">
                                    <button type="button" onclick="testDebugUpload()" class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">
                                        🔧 Test Debug Upload
                                    </button>
                                </div>
                            </div>
                        </div>
                        <input id="fileInput" type="file" class="hidden" accept="image/*,video/*,audio/*,.pdf,.doc,.docx,.txt,.csv,.json" />
                    </div>

                    <!-- Progress Bar -->
                    <div id="uploadProgress" class="hidden mt-4">
                        <div class="bg-gray-200 rounded-full h-2">
                            <div id="progressBar" class="bg-blue-600 h-2 rounded-full" style="width: 0%"></div>
                        </div>
                        <p id="progressText" class="text-sm text-gray-600 mt-1">Uploading...</p>
                    </div>

                    <!-- Provider Compatibility Info -->
                    <div class="mt-4 p-4 bg-blue-50 rounded-lg">
                        <h4 class="text-sm font-medium text-blue-900 mb-2">Kompatibilitas Provider:</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
                            <div class="bg-white p-2 rounded border">
                                <div class="font-medium text-green-700 mb-1">✓ Gemini</div>
                                <div class="text-gray-600">Gambar, Video, Audio, PDF, <strong>Word (.docx)</strong> - auto-convert ke text, Spreadsheet, Text files</div>
                            </div>
                            <div class="bg-white p-2 rounded border">
                                <div class="font-medium text-yellow-700 mb-1">⚠ ChatGPT</div>
                                <div class="text-gray-600">Gambar (PNG, JPG, WebP, GIF), <strong>Word (.docx)</strong> - auto-convert ke text, PDF, Text files</div>
                            </div>
                            <div class="bg-white p-2 rounded border">
                                <div class="font-medium text-red-700 mb-1">✗ DeepSeek</div>
                                <div class="text-gray-600">Tidak mendukung file upload</div>
                            </div>
                        </div>
                        <div class="mt-2 p-2 bg-yellow-50 border border-yellow-200 rounded text-xs">
                            <strong>Catatan:</strong> File Word (.docx) akan otomatis dikonversi menjadi text sebelum dikirim ke AI. 
                            Pastikan file Word tidak terproteksi password dan berisi text yang bisa dibaca.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Files List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">File Tersimpan ({{ count($files) }})</h3>

                    @if(count($files) > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($files as $file)
                                <div class="border rounded-lg p-4 hover:shadow-md transition-shadow" data-file-id="{{ $file->id }}">
                                    <div class="flex items-start justify-between mb-2">
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-sm font-medium text-gray-900 truncate" title="{{ $file->original_name }}">
                                                {{ $file->original_name }}
                                            </h4>
                                            <div class="mt-1 flex items-center text-xs text-gray-500 space-x-2">
                                                <span class="px-2 py-1 bg-gray-100 rounded-full">{{ strtoupper($file->file_type) }}</span>
                                                <span>{{ $file->getHumanReadableSize() }}</span>
                                            </div>
                                        </div>
                                        <button onclick="deleteFile({{ $file->id }})" class="text-red-600 hover:text-red-800 ml-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <!-- Provider Compatibility -->
                                    <div class="mb-3">
                                        @if($file->provider_compatibility === 'both')
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                ✓ Gemini & ChatGPT
                                            </span>
                                        @elseif($file->provider_compatibility === 'gemini')
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                ✓ Gemini
                                            </span>
                                        @elseif($file->provider_compatibility === 'chatgpt')
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                ✓ ChatGPT
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                ✗ Tidak Kompatibel
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Status -->
                                    <div class="mb-3">
                                        @if($file->status === 'completed')
                                            <div class="text-xs text-green-600 flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                                Siap digunakan
                                            </div>
                                        @elseif($file->status === 'processing')
                                            <div class="text-xs text-yellow-600 flex items-center">
                                                <svg class="animate-spin w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                                Memproses...
                                            </div>
                                        @elseif($file->status === 'failed')
                                            <div class="text-xs text-red-600 flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                </svg>
                                                Gagal diproses
                                            </div>
                                        @else
                                            <div class="text-xs text-gray-600">Uploaded</div>
                                        @endif
                                    </div>

                                    <!-- File Preview -->
                                    @if($file->file_type === 'image')
                                        <div class="mb-3">
                                            <img src="{{ $file->getUrl() }}" alt="{{ $file->original_name }}" class="w-full h-32 object-cover rounded">
                                        </div>
                                    @endif

                                    <!-- Upload Date -->
                                    <div class="text-xs text-gray-500">
                                        Diupload {{ $file->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada file</h3>
                            <p class="mt-1 text-sm text-gray-500">Mulai dengan mengupload file pertama Anda.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        // File upload functionality
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('fileInput');
        const uploadProgress = document.getElementById('uploadProgress');
        const progressBar = document.getElementById('progressBar');
        const progressText = document.getElementById('progressText');

        // Drag and drop handlers
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('border-indigo-300', 'bg-indigo-50');
        });

        dropZone.addEventListener('dragleave', (e) => {
            e.preventDefault();
            dropZone.classList.remove('border-indigo-300', 'bg-indigo-50');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('border-indigo-300', 'bg-indigo-50');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                uploadFile(files[0]);
            }
        });

        // File input change handler
        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                uploadFile(e.target.files[0]);
            }
        });

        // Upload file function
        function uploadFile(file) {
            const formData = new FormData();
            formData.append('file', file);
            formData.append('_token', '{{ csrf_token() }}');

            // Show progress
            uploadProgress.classList.remove('hidden');
            progressBar.style.width = '0%';
            progressText.textContent = 'Mengupload file...';

            console.log('Starting upload:', {
                fileName: file.name,
                fileSize: file.size,
                fileType: file.type,
                isWordFile: file.type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            });

            fetch('{{ route("file-uploads.upload") }}', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', [...response.headers.entries()]);
                
                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    console.error('Response is not JSON, content-type:', contentType);
                    return response.text().then(text => {
                        console.error('Response body (HTML):', text.substring(0, 500));
                        throw new Error('Server returned HTML instead of JSON. Check Laravel logs for PHP errors.');
                    });
                }
                
                return response.json();
            })
            .then(data => {
                console.log('Upload response:', data);
                
                if (data.success) {
                    progressBar.style.width = '100%';
                    progressText.textContent = 'Upload berhasil!';
                    
                    // Log file processing details for Word files
                    if (data.file && data.file.upload_response) {
                        console.log('File processing details:', data.file.upload_response);
                        
                        // Show specific success message for Word files
                        if (file.type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document') {
                            const geminiResponse = data.file.upload_response.gemini;
                            const chatgptResponse = data.file.upload_response.chatgpt;
                            
                            if (geminiResponse && geminiResponse.type === 'text_extraction') {
                                console.log('Word file successfully converted to text for Gemini:', {
                                    textLength: geminiResponse.extracted_text.length,
                                    elementsProcessed: geminiResponse.elements_processed
                                });
                                progressText.textContent = 'File Word berhasil dikonversi ke text!';
                            }
                            
                            if (chatgptResponse && chatgptResponse.type === 'text') {
                                console.log('Word file successfully converted to text for ChatGPT:', {
                                    textLength: chatgptResponse.content.length,
                                    elementsProcessed: chatgptResponse.elements_processed
                                });
                            }
                        }
                    }
                    
                    // Reload page after short delay
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    throw new Error(data.message || 'Upload gagal');
                }
            })
            .catch(error => {
                console.error('Upload error:', error);
                progressBar.style.width = '0%';
                progressText.textContent = 'Upload gagal: ' + error.message;
                progressText.classList.add('text-red-600');
                
                // Show error details for Word files
                if (file.type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document') {
                    console.error('Word file upload failed. This might be due to:');
                    console.error('1. File is password protected');
                    console.error('2. File is corrupted');
                    console.error('3. File contains no readable text');
                    console.error('4. PhpWord library issue');
                }
                
                setTimeout(() => {
                    uploadProgress.classList.add('hidden');
                    progressText.classList.remove('text-red-600');
                }, 5000);
            });
        }

        // Delete file function
        async function deleteFile(fileId) {
            const confirmed = await window.showConfirmation(
                'Apakah Anda yakin ingin menghapus file ini? Tindakan ini tidak dapat dibatalkan.',
                'Hapus File',
                'Ya, Hapus',
                'Batal'
            );
            
            if (!confirmed) {
                return;
            }

            fetch(`/file-uploads/${fileId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove file card from DOM
                    const fileCard = document.querySelector(`[data-file-id="${fileId}"]`);
                    if (fileCard) {
                        fileCard.remove();
                    }
                    
                    // Show success notification instead of alert
                    showNotification(data.message, 'success');
                } else {
                    throw new Error(data.message || 'Gagal menghapus file');
                }
            })
            .catch(error => {
                console.error('Delete error:', error);
                showNotification('Gagal menghapus file: ' + error.message, 'error');
            });
        }

        // Show notification function
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg transition-all duration-300 ${
                type === 'success' ? 'bg-green-500 text-white' : 
                type === 'error' ? 'bg-red-500 text-white' : 
                'bg-blue-500 text-white'
            }`;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            // Animate in
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 10);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Test debug upload function
        function testDebugUpload() {
            // Create a simple test file
            const testContent = 'Test file content for debugging upload functionality';
            const testFile = new File([testContent], 'test.txt', { type: 'text/plain' });
            
            console.log('Testing debug upload with file:', {
                name: testFile.name,
                size: testFile.size,
                type: testFile.type
            });
            
            const formData = new FormData();
            formData.append('file', testFile);
            formData.append('_token', '{{ csrf_token() }}');

            // Show progress
            uploadProgress.classList.remove('hidden');
            progressBar.style.width = '0%';
            progressText.textContent = 'Testing debug upload...';

            fetch('{{ route("debug.upload") }}', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                console.log('Debug upload response status:', response.status);
                console.log('Debug upload response headers:', [...response.headers.entries()]);
                
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    console.error('Debug upload response is not JSON, content-type:', contentType);
                    return response.text().then(text => {
                        console.error('Debug upload response body (HTML):', text.substring(0, 500));
                        throw new Error('Debug upload: Server returned HTML instead of JSON');
                    });
                }
                
                return response.json();
            })
            .then(data => {
                console.log('Debug upload response:', data);
                
                if (data.success) {
                    progressBar.style.width = '100%';
                    progressText.textContent = 'Debug upload berhasil! Sekarang coba upload normal.';
                    progressText.classList.add('text-green-600');
                } else {
                    throw new Error(data.message || 'Debug upload gagal');
                }
            })
            .catch(error => {
                console.error('Debug upload error:', error);
                progressBar.style.width = '0%';
                progressText.textContent = 'Debug upload gagal: ' + error.message;
                progressText.classList.add('text-red-600');
            })
            .finally(() => {
                setTimeout(() => {
                    uploadProgress.classList.add('hidden');
                    progressText.classList.remove('text-green-600', 'text-red-600');
                }, 3000);
            });
        }
    </script>
</x-app-layout> 