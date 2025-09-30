                    <!-- File Upload Area -->
                    <div id="fileUploadArea" class="border-2 border-dashed border-gray-300 rounded-lg p-4 mb-4 hidden">
                        <div class="text-center">
                            <svg class="mx-auto h-8 w-8 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <p class="mt-2 text-sm text-gray-600">Drop file atau klik untuk pilih file</p>
                            <p class="text-xs text-gray-500">File yang kompatibel dengan {{ $chat->aiProvider->name }}</p>
                        </div>
                        <input id="attachmentInput" type="file" class="hidden" accept="image/*,video/*,audio/*,.pdf,.doc,.docx,.txt,.csv,.json" />
                    </div>

                    <!-- Selected Files Preview -->
                    <div id="selectedFilesPreview" class="mb-4 hidden">
                        <div class="text-sm font-medium text-gray-700 mb-2">File yang dipilih:</div>
                        <div id="filesList" class="space-y-2"></div>
                    </div>

                    <!-- Message Input -->
                    <form id="chatForm" class="flex items-end space-x-3">
                        <div class="flex-1">
                            <textarea
                                id="messageInput"
                                name="message"
                                rows="1"
                                class="block w-full resize-none border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="Ketik pesan Anda..."
                                required
                            ></textarea>
                        </div>
                        <div class="flex space-x-2">
                            <!-- Attachment Button -->
                            <button type="button" id="attachmentBtn" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                                </svg>
                            </button>
                            <!-- Send Button -->
                            <button
                                type="submit"
                                id="sendButton"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                </svg>
                            </button>
                        </div>
                    </form> 