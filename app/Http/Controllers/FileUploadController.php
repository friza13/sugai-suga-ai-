<?php

namespace App\Http\Controllers;

use App\Models\FileUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Settings;

class FileUploadController extends Controller
{
    /**
     * Menampilkan halaman manajemen file
     */
    public function index()
    {
        $files = Auth::user()->fileUploads()
            ->orderBy('created_at', 'desc')
            ->get();

        return view('file-uploads.index', compact('files'));
    }

    /**
     * Upload file dan upload ke provider yang kompatibel
     */
    public function upload(Request $request)
    {
        // Log request untuk debug
        Log::info('File upload started', [
            'user_id' => Auth::id(),
            'files_count' => $request->hasFile('file') ? 1 : 0,
            'ip_address' => $request->ip(),
            'user_agent' => substr($request->header('User-Agent'), 0, 100)
        ]);

        try {
            // Enhanced validation dengan multiple security checks
            $request->validate([
                'file' => [
                    'required',
                    'file',
                    'max:51200', // 50MB base limit
                    function ($attribute, $value, $fail) {
                        if (!$value) return;
                        
                        // Security checks
                        $this->performSecurityChecks($value, $fail);
                    },
                ],
            ], [
                'file.required' => 'File harus dipilih',
                'file.file' => 'File tidak valid',
                'file.max' => 'Ukuran file maksimal 50MB',
            ]);

            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $mimeType = $file->getMimeType();
            $fileSize = $file->getSize();
            $fileExtension = strtolower($file->getClientOriginalExtension());
            
            // Enhanced file size validation berdasarkan tipe file
            $this->validateFileTypeAndSize($mimeType, $fileExtension, $fileSize);
            
            // Security validation untuk nama file
            $this->validateFileName($originalName);
            
            Log::info('File details', [
                'original_name' => $originalName,
                'mime_type' => $mimeType,
                'file_size' => $fileSize,
                'file_extension' => $fileExtension
            ]);
            
            // Generate unique filename dengan sanitization
            $sanitizedBaseName = $this->sanitizeFileName(pathinfo($originalName, PATHINFO_FILENAME));
            $filename = Str::uuid() . '_' . $sanitizedBaseName . '.' . $fileExtension;
            
            // Determine file type and provider compatibility
            $fileType = FileUpload::determineFileType($mimeType);
            $providerCompatibility = FileUpload::determineProviderCompatibility($mimeType);
            
            Log::info('File processing info', [
                'file_type' => $fileType,
                'provider_compatibility' => $providerCompatibility,
                'sanitized_filename' => $filename
            ]);
            
            // Store file locally dengan additional checks
            $filePath = $file->storeAs('uploads', $filename, 'public');
            
            if (!$filePath) {
                throw new \Exception('Gagal menyimpan file ke storage');
            }
            
            // Verify stored file integrity
            $storedFileSize = Storage::disk('public')->size($filePath);
            if ($storedFileSize !== $fileSize) {
                Storage::disk('public')->delete($filePath);
                throw new \Exception('File integrity check failed');
            }
            
            Log::info('File stored locally', [
                'file_path' => $filePath,
                'stored_size' => $storedFileSize,
                'original_size' => $fileSize
            ]);
            
            // Create database record
            $fileUpload = FileUpload::create([
                'user_id' => Auth::id(),
                'original_name' => $originalName,
                'file_name' => $filename,
                'file_path' => $filePath,
                'file_type' => $fileType,
                'mime_type' => $mimeType,
                'file_size' => $fileSize,
                'provider_compatibility' => $providerCompatibility,
                'status' => 'uploaded',
            ]);

            Log::info('Database record created', ['file_upload_id' => $fileUpload->id]);

            // Upload ke provider yang kompatibel
            $this->uploadToProviders($fileUpload);

            Log::info('File upload completed successfully', ['file_id' => $fileUpload->id]);

            return response()->json([
                'success' => true,
                'file' => $fileUpload,
                'message' => 'File berhasil diupload!'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error in file upload', [
                'errors' => $e->errors(),
                'user_id' => Auth::id(),
                'ip_address' => $request->ip()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal: ' . implode(', ', array_flatten($e->errors()))
            ], 422);
            
        } catch (\Exception $e) {
            Log::error('File upload error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id(),
                'ip_address' => $request->ip()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupload file: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Perform comprehensive security checks on uploaded file
     */
    private function performSecurityChecks($file, $fail)
    {
        $originalName = $file->getClientOriginalName();
        $mimeType = $file->getMimeType();
        $fileSize = $file->getSize();
        $fileExtension = strtolower($file->getClientOriginalExtension());

        // 1. Check file size (additional to Laravel validation)
        if ($fileSize > 50 * 1024 * 1024) {
            $fail('File terlalu besar. Maksimal 50MB.');
            return;
        }

        // 2. Validate file extension
        $allowedExtensions = [
            // Images
            'jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg',
            // Documents
            'pdf', 'doc', 'docx', 'txt', 'rtf', 'odt',
            // Spreadsheets
            'xls', 'xlsx', 'csv', 'ods',
            // Presentations
            'ppt', 'pptx', 'odp',
            // Code/Text
            'html', 'htm', 'xml', 'json', 'css', 'js', 'py', 'php', 'java', 'cpp', 'c', 'h',
            // Archives
            'zip', 'rar', '7z', 'tar', 'gz',
            // Audio/Video (limited)
            'mp3', 'wav', 'mp4', 'avi', 'mov'
        ];

        if (!in_array($fileExtension, $allowedExtensions)) {
            $fail("Tipe file '$fileExtension' tidak diizinkan.");
            return;
        }

        // 3. Check dangerous file patterns
        $dangerousPatterns = [
            '\.exe$', '\.bat$', '\.cmd$', '\.com$', '\.scr$', '\.pif$',
            '\.vbs$', '\.vbe$', '\.js$', '\.jse$', '\.wsf$', '\.wsh$',
            '\.msi$', '\.msp$', '\.hta$', '\.cpl$', '\.dll$', '\.ocx$',
            '\.sys$', '\.drv$'
        ];

        foreach ($dangerousPatterns as $pattern) {
            if (preg_match("/$pattern/i", $originalName)) {
                $fail('File berpotensi berbahaya tidak diizinkan.');
                return;
            }
        }

        // 4. Check file content matches extension (basic check)
        $this->validateFileContentConsistency($file, $mimeType, $fileExtension, $fail);

        // 5. Check for suspicious filenames
        if (preg_match('/[<>:"|?*]/', $originalName)) {
            $fail('Nama file mengandung karakter yang tidak diizinkan.');
            return;
        }

        // 6. Check filename length
        if (strlen($originalName) > 255) {
            $fail('Nama file terlalu panjang (maksimal 255 karakter).');
            return;
        }
    }

    /**
     * Validate file type specific size limits
     */
    private function validateFileTypeAndSize($mimeType, $fileExtension, $fileSize)
    {
        $limits = [
            // Images - smaller limit
            'image' => 10 * 1024 * 1024, // 10MB
            // Documents - medium limit
            'document' => 25 * 1024 * 1024, // 25MB
            // Archives - larger limit
            'archive' => 50 * 1024 * 1024, // 50MB
            // Videos - largest limit but still restricted
            'video' => 100 * 1024 * 1024, // 100MB (but note: base validation is 50MB)
        ];

        $category = $this->getFileCategory($mimeType, $fileExtension);
        $limit = $limits[$category] ?? 20 * 1024 * 1024; // Default 20MB

        if ($fileSize > $limit) {
            $limitMB = round($limit / (1024 * 1024));
            throw new \Exception("File terlalu besar untuk kategori '$category'. Maksimal {$limitMB}MB.");
        }
    }

    /**
     * Get file category for size validation
     */
    private function getFileCategory($mimeType, $fileExtension)
    {
        if (str_starts_with($mimeType, 'image/')) {
            return 'image';
        }

        if (str_starts_with($mimeType, 'video/')) {
            return 'video';
        }

        $archiveExtensions = ['zip', 'rar', '7z', 'tar', 'gz'];
        if (in_array($fileExtension, $archiveExtensions)) {
            return 'archive';
        }

        return 'document';
    }

    /**
     * Validate file content consistency
     */
    private function validateFileContentConsistency($file, $mimeType, $fileExtension, $fail)
    {
        // Read first few bytes to check file signature
        $handle = fopen($file->getRealPath(), 'rb');
        if (!$handle) return;

        $header = fread($handle, 32);
        fclose($handle);

        // Common file signatures
        $signatures = [
            'jpg' => ["\xFF\xD8\xFF"],
            'png' => ["\x89PNG\r\n\x1a\n"],
            'gif' => ["GIF87a", "GIF89a"],
            'pdf' => ["%PDF"],
            'zip' => ["PK\x03\x04", "PK\x05\x06", "PK\x07\x08"],
        ];

        if (isset($signatures[$fileExtension])) {
            $validSignature = false;
            foreach ($signatures[$fileExtension] as $signature) {
                if (str_starts_with($header, $signature)) {
                    $validSignature = true;
                    break;
                }
            }

            if (!$validSignature) {
                $fail("File tidak sesuai dengan ekstensi '$fileExtension'.");
                return;
            }
        }
    }

    /**
     * Validate filename for security
     */
    private function validateFileName($filename)
    {
        // Check for directory traversal attempts
        if (str_contains($filename, '..') || str_contains($filename, '/') || str_contains($filename, '\\')) {
            throw new \Exception('Nama file tidak valid (mengandung path traversal).');
        }

        // Check for null bytes
        if (str_contains($filename, "\x00")) {
            throw new \Exception('Nama file mengandung null byte.');
        }
    }

    /**
     * Sanitize filename for safe storage
     */
    private function sanitizeFileName($filename)
    {
        // Remove dangerous characters
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
        
        // Remove multiple underscores
        $filename = preg_replace('/_+/', '_', $filename);
        
        // Trim underscores from start/end
        $filename = trim($filename, '_');
        
        // Ensure it's not empty
        if (empty($filename)) {
            $filename = 'file';
        }
        
        // Limit length
        return substr($filename, 0, 50);
    }

    /**
     * Upload file ke provider API yang kompatibel
     */
    private function uploadToProviders(FileUpload $fileUpload)
    {
        $user = Auth::user();
        $filePath = storage_path('app/public/' . $fileUpload->file_path);
        $uploadResponses = [];

        Log::info('Starting provider upload', [
            'file_id' => $fileUpload->id,
            'stored_file_path' => $fileUpload->file_path,
            'full_file_path' => $filePath,
            'file_exists' => file_exists($filePath),
            'file_readable' => is_readable($filePath),
            'file_size_on_disk' => file_exists($filePath) ? filesize($filePath) : 'N/A',
            'compatibility' => $fileUpload->provider_compatibility,
            'mime_type' => $fileUpload->mime_type
        ]);

        // Jika file tidak ditemukan di path utama, coba path alternatif
        if (!file_exists($filePath)) {
            $alternativePath = storage_path('app/' . $fileUpload->file_path);
            Log::info('Trying alternative path', [
                'alternative_path' => $alternativePath,
                'alternative_exists' => file_exists($alternativePath)
            ]);
            
            if (file_exists($alternativePath)) {
                $filePath = $alternativePath;
                Log::info('Using alternative path for file processing');
            } else {
                Log::error('File not found in any expected location', [
                    'primary_path' => storage_path('app/public/' . $fileUpload->file_path),
                    'alternative_path' => $alternativePath,
                    'stored_path' => $fileUpload->file_path
                ]);
                throw new \Exception('File tidak ditemukan di storage: ' . $fileUpload->original_name);
            }
        }

        try {
            // Upload ke Gemini jika kompatibel
            if ($fileUpload->isCompatibleWith('gemini') && $user->gemini_api_key) {
                Log::info('Attempting Gemini upload');
                
                $geminiResponse = $this->uploadToGemini($filePath, $fileUpload, $user->gemini_api_key);
                if ($geminiResponse) {
                    $uploadResponses['gemini'] = $geminiResponse;
                    Log::info('Gemini upload successful');
                } else {
                    Log::warning('Gemini upload failed');
                }
            } else {
                Log::info('Skipping Gemini upload', [
                    'compatible' => $fileUpload->isCompatibleWith('gemini'),
                    'has_api_key' => !empty($user->gemini_api_key)
                ]);
            }

            // Upload ke ChatGPT jika kompatibel
            if ($fileUpload->isCompatibleWith('chatgpt') && $user->chatgpt_api_key) {
                Log::info('Attempting ChatGPT upload');
                
                $chatgptResponse = $this->uploadToChatGPT($filePath, $fileUpload, $user->chatgpt_api_key);
                if ($chatgptResponse) {
                    $uploadResponses['chatgpt'] = $chatgptResponse;
                    Log::info('ChatGPT upload successful');
                } else {
                    Log::warning('ChatGPT upload failed');
                }
            } else {
                Log::info('Skipping ChatGPT upload', [
                    'compatible' => $fileUpload->isCompatibleWith('chatgpt'),
                    'has_api_key' => !empty($user->chatgpt_api_key)
                ]);
            }

            // Update status dan response
            if (!empty($uploadResponses)) {
                $fileUpload->update([
                    'upload_response' => $uploadResponses,
                    'status' => 'completed'
                ]);
                Log::info('File upload status updated to completed');
            } else {
                Log::info('No provider uploads performed, keeping status as uploaded');
            }

        } catch (\Exception $e) {
            Log::error('Provider upload error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file_id' => $fileUpload->id
            ]);
            
            $fileUpload->update(['status' => 'failed']);
            
            // Re-throw agar error bisa ditangani di level atas
            throw $e;
        }
    }

    /**
     * Upload file ke Gemini - menggunakan inlineData approach untuk lebih reliable
     */
    private function uploadToGemini($filePath, FileUpload $fileUpload, $apiKey)
    {
        try {
            Log::info('Gemini upload started', [
                'file_type' => $fileUpload->file_type,
                'mime_type' => $fileUpload->mime_type,
                'original_name' => $fileUpload->original_name
            ]);

            // Handle file Word (.docx) - SELALU konversi ke text, JANGAN kirim binary ke Gemini
            if ($fileUpload->mime_type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document') {
                Log::info('Processing Word file for Gemini - converting to text');
                return $this->handleWordFileForGemini($filePath, $fileUpload);
            }
            
            // Handle text files - langsung baca content
            if (in_array($fileUpload->mime_type, ['text/plain', 'text/csv', 'application/json'])) {
                Log::info('Processing text file for Gemini');
                return $this->handleTextFileForGemini($filePath, $fileUpload);
            }
            
            // Handle image files - gunakan inlineData base64 HANYA untuk image yang didukung
            if (str_starts_with($fileUpload->mime_type, 'image/')) {
                $supportedImageTypes = ['image/png', 'image/jpeg', 'image/webp', 'image/gif'];
                if (in_array($fileUpload->mime_type, $supportedImageTypes)) {
                    Log::info('Processing supported image file for Gemini');
                    return $this->handleImageFileForGemini($filePath, $fileUpload);
                } else {
                    Log::warning('Unsupported image type for Gemini', ['mime_type' => $fileUpload->mime_type]);
                    return null;
                }
            }
            
            // Untuk file lain yang didukung Gemini (PDF, video, audio)
            $supportedTypes = [
                'application/pdf',
                'video/mp4', 'video/mpeg', 'video/quicktime', 'video/avi', 'video/x-flv', 'video/mpg', 'video/webm', 'video/wmv', 'video/3gpp',
                'audio/wav', 'audio/mp3', 'audio/aiff', 'audio/aac', 'audio/ogg', 'audio/flac'
            ];
            
            if (in_array($fileUpload->mime_type, $supportedTypes)) {
                Log::info('Processing supported file type for Gemini');
                return $this->handleBinaryFileForGemini($filePath, $fileUpload);
            }
            
            Log::warning('File type not supported by Gemini', ['mime_type' => $fileUpload->mime_type]);
            return null;

        } catch (\Exception $e) {
            Log::error('Gemini upload error', [
                'error' => $e->getMessage(),
                'file' => $fileUpload->original_name,
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }
    
    /**
     * Handle file Word dengan konversi ke text
     */
    private function handleWordFileForGemini($filePath, FileUpload $fileUpload)
    {
        try {
            Log::info('Attempting to process Word file', [
                'file_path' => $filePath,
                'original_name' => $fileUpload->original_name,
                'file_exists' => file_exists($filePath),
                'file_size' => filesize($filePath)
            ]);

            // Cek apakah PhpWord class tersedia
            if (!class_exists('PhpOffice\PhpWord\IOFactory')) {
                Log::error('PhpWord not available, cannot process Word file');
                throw new \Exception('PhpWord library tidak tersedia untuk memproses file Word');
            }

            // Cek apakah file ada dan bisa dibaca
            if (!file_exists($filePath) || !is_readable($filePath)) {
                throw new \Exception('File Word tidak dapat dibaca atau tidak ditemukan');
            }

            // Load dokumen Word dengan error handling yang lebih baik
            try {
                $phpWord = IOFactory::load($filePath);
            } catch (\Exception $e) {
                Log::error('Failed to load Word document', [
                    'error' => $e->getMessage(),
                    'file' => $fileUpload->original_name
                ]);
                throw new \Exception('Gagal membuka file Word: ' . $e->getMessage());
            }
            
            // Ekstrak text dari semua section dengan metode yang lebih comprehensive
            $textContent = '';
            $elementCount = 0;
            
            foreach ($phpWord->getSections() as $sectionIndex => $section) {
                Log::info("Processing section {$sectionIndex}");
                
                foreach ($section->getElements() as $elementIndex => $element) {
                    $elementCount++;
                    $elementType = get_class($element);
                    
                    // Handle TextRun elements (paragraphs with mixed formatting)
                    if ($element instanceof \PhpOffice\PhpWord\Element\TextRun) {
                        foreach ($element->getElements() as $textElement) {
                            if ($textElement instanceof \PhpOffice\PhpWord\Element\Text) {
                                $textContent .= $textElement->getText() . ' ';
                            }
                        }
                        $textContent .= "\n";
                    }
                    // Handle simple Text elements
                    elseif ($element instanceof \PhpOffice\PhpWord\Element\Text) {
                        $textContent .= $element->getText() . "\n";
                    }
                    // Handle Table elements
                    elseif ($element instanceof \PhpOffice\PhpWord\Element\Table) {
                        foreach ($element->getRows() as $row) {
                            foreach ($row->getCells() as $cell) {
                                foreach ($cell->getElements() as $cellElement) {
                                    if ($cellElement instanceof \PhpOffice\PhpWord\Element\TextRun) {
                                        foreach ($cellElement->getElements() as $textElement) {
                                            if ($textElement instanceof \PhpOffice\PhpWord\Element\Text) {
                                                $textContent .= $textElement->getText() . ' ';
                                            }
                                        }
                                    } elseif ($cellElement instanceof \PhpOffice\PhpWord\Element\Text) {
                                        $textContent .= $cellElement->getText() . ' ';
                                    }
                                }
                                $textContent .= "\t"; // Tab separator for cells
                            }
                            $textContent .= "\n"; // New line for rows
                        }
                    }
                    // Fallback untuk element lain yang memiliki method getText
                    elseif (method_exists($element, 'getText')) {
                        $textContent .= $element->getText() . "\n";
                    }
                    // Fallback untuk element yang memiliki sub-elements
                    elseif (method_exists($element, 'getElements')) {
                        foreach ($element->getElements() as $subElement) {
                            if (method_exists($subElement, 'getText')) {
                                $textContent .= $subElement->getText() . "\n";
                            }
                        }
                    }
                    
                    Log::debug("Processed element {$elementIndex} of type {$elementType}");
                }
            }
            
            // Clean up the extracted text
            $textContent = trim($textContent);
            $textContent = preg_replace('/\n\s*\n/', "\n\n", $textContent); // Remove excessive line breaks
            $textContent = preg_replace('/[ \t]+/', ' ', $textContent); // Normalize spaces
            
            Log::info('Word file processing completed', [
                'original_file' => $fileUpload->original_name,
                'text_length' => strlen($textContent),
                'elements_processed' => $elementCount,
                'has_content' => !empty($textContent)
            ]);
            
            if (empty($textContent)) {
                Log::warning('No text extracted from Word file', [
                    'file' => $fileUpload->original_name,
                    'elements_processed' => $elementCount
                ]);
                throw new \Exception('Tidak dapat mengekstrak teks dari file Word - file mungkin kosong, terproteksi, atau berformat tidak didukung');
            }
            
            return [
                'type' => 'text_extraction',
                'original_mime_type' => $fileUpload->mime_type,
                'extracted_text' => $textContent,
                'extraction_method' => 'phpword',
                'elements_processed' => $elementCount
            ];
            
        } catch (\Exception $e) {
            Log::error('Error extracting text from Word file', [
                'error' => $e->getMessage(),
                'file' => $fileUpload->original_name,
                'trace' => $e->getTraceAsString()
            ]);
            
            // JANGAN fallback ke binary - Gemini tidak support Word file binary
            throw new \Exception('Gagal memproses file Word: ' . $e->getMessage());
        }
    }
    
    /**
     * Handle text files untuk Gemini
     */
    private function handleTextFileForGemini($filePath, FileUpload $fileUpload)
    {
        try {
            $textContent = file_get_contents($filePath);
            
            return [
                'type' => 'text_content',
                'mime_type' => $fileUpload->mime_type,
                'content' => $textContent
            ];
            
        } catch (\Exception $e) {
            Log::error('Error reading text file: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Handle image files untuk Gemini dengan inlineData base64
     */
    private function handleImageFileForGemini($filePath, FileUpload $fileUpload)
    {
        try {
            $fileContent = file_get_contents($filePath);
            $base64Content = base64_encode($fileContent);
            
            return [
                'type' => 'inline_data',
                'mime_type' => $fileUpload->mime_type,
                'data' => $base64Content
            ];
            
        } catch (\Exception $e) {
            Log::error('Error encoding image file to base64: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Handle binary files (PDF, video, audio) untuk Gemini
     */
    private function handleBinaryFileForGemini($filePath, FileUpload $fileUpload)
    {
        try {
            // Untuk file besar, batasi ukuran
            if ($fileUpload->file_size > 20 * 1024 * 1024) { // 20MB limit
                throw new \Exception('File terlalu besar untuk diproses via inlineData (max 20MB)');
            }
            
            $fileContent = file_get_contents($filePath);
            $base64Content = base64_encode($fileContent);
            
            return [
                'type' => 'inline_data',
                'mime_type' => $fileUpload->mime_type,
                'data' => $base64Content
            ];
            
        } catch (\Exception $e) {
            Log::error('Error encoding binary file to base64: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Upload file ke OpenAI (ChatGPT) - Note: ChatGPT tidak memiliki Files API untuk multimodal
     * Kita simpan informasi file untuk digunakan nanti dalam chat
     */
    private function uploadToChatGPT($filePath, FileUpload $fileUpload, $apiKey)
    {
        try {
            // Handle file Word (.docx) - konversi ke text
            if ($fileUpload->mime_type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document') {
                return $this->handleWordFileForChatGPT($filePath, $fileUpload);
            }
            
            // ChatGPT tidak memiliki Files API seperti Gemini
            // Kita encode file sebagai base64 untuk disimpan
            if ($fileUpload->file_type === 'image') {
                $base64Content = base64_encode(file_get_contents($filePath));
                return [
                    'type' => 'base64',
                    'content' => $base64Content,
                    'mime_type' => $fileUpload->mime_type
                ];
            }

            // Untuk file lain, baca sebagai text jika memungkinkan
            if (in_array($fileUpload->mime_type, ['text/plain', 'application/json', 'text/csv'])) {
                $textContent = file_get_contents($filePath);
                return [
                    'type' => 'text',
                    'content' => $textContent,
                    'mime_type' => $fileUpload->mime_type
                ];
            }

            return [
                'type' => 'reference',
                'path' => $filePath,
                'mime_type' => $fileUpload->mime_type
            ];

        } catch (\Exception $e) {
            Log::error('ChatGPT file preparation error: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Handle file Word untuk ChatGPT dengan konversi ke text
     */
    private function handleWordFileForChatGPT($filePath, FileUpload $fileUpload)
    {
        try {
            Log::info('Attempting to process Word file for ChatGPT', [
                'file_path' => $filePath,
                'original_name' => $fileUpload->original_name,
                'file_exists' => file_exists($filePath),
                'file_size' => filesize($filePath)
            ]);

            // Cek apakah PhpWord class tersedia
            if (!class_exists('PhpOffice\PhpWord\IOFactory')) {
                Log::error('PhpWord not available, cannot process Word file');
                throw new \Exception('PhpWord library tidak tersedia untuk memproses file Word');
            }

            // Cek apakah file ada dan bisa dibaca
            if (!file_exists($filePath) || !is_readable($filePath)) {
                throw new \Exception('File Word tidak dapat dibaca atau tidak ditemukan');
            }

            // Load dokumen Word dengan error handling yang lebih baik
            try {
                $phpWord = IOFactory::load($filePath);
            } catch (\Exception $e) {
                Log::error('Failed to load Word document for ChatGPT', [
                    'error' => $e->getMessage(),
                    'file' => $fileUpload->original_name
                ]);
                throw new \Exception('Gagal membuka file Word: ' . $e->getMessage());
            }
            
            // Ekstrak text dari semua section dengan metode yang sama seperti Gemini
            $textContent = '';
            $elementCount = 0;
            
            foreach ($phpWord->getSections() as $sectionIndex => $section) {
                foreach ($section->getElements() as $elementIndex => $element) {
                    $elementCount++;
                    
                    // Handle TextRun elements (paragraphs with mixed formatting)
                    if ($element instanceof \PhpOffice\PhpWord\Element\TextRun) {
                        foreach ($element->getElements() as $textElement) {
                            if ($textElement instanceof \PhpOffice\PhpWord\Element\Text) {
                                $textContent .= $textElement->getText() . ' ';
                            }
                        }
                        $textContent .= "\n";
                    }
                    // Handle simple Text elements
                    elseif ($element instanceof \PhpOffice\PhpWord\Element\Text) {
                        $textContent .= $element->getText() . "\n";
                    }
                    // Handle Table elements
                    elseif ($element instanceof \PhpOffice\PhpWord\Element\Table) {
                        foreach ($element->getRows() as $row) {
                            foreach ($row->getCells() as $cell) {
                                foreach ($cell->getElements() as $cellElement) {
                                    if ($cellElement instanceof \PhpOffice\PhpWord\Element\TextRun) {
                                        foreach ($cellElement->getElements() as $textElement) {
                                            if ($textElement instanceof \PhpOffice\PhpWord\Element\Text) {
                                                $textContent .= $textElement->getText() . ' ';
                                            }
                                        }
                                    } elseif ($cellElement instanceof \PhpOffice\PhpWord\Element\Text) {
                                        $textContent .= $cellElement->getText() . ' ';
                                    }
                                }
                                $textContent .= "\t"; // Tab separator for cells
                            }
                            $textContent .= "\n"; // New line for rows
                        }
                    }
                    // Fallback untuk element lain yang memiliki method getText
                    elseif (method_exists($element, 'getText')) {
                        $textContent .= $element->getText() . "\n";
                    }
                    // Fallback untuk element yang memiliki sub-elements
                    elseif (method_exists($element, 'getElements')) {
                        foreach ($element->getElements() as $subElement) {
                            if (method_exists($subElement, 'getText')) {
                                $textContent .= $subElement->getText() . "\n";
                            }
                        }
                    }
                }
            }
            
            // Clean up the extracted text
            $textContent = trim($textContent);
            $textContent = preg_replace('/\n\s*\n/', "\n\n", $textContent); // Remove excessive line breaks
            $textContent = preg_replace('/[ \t]+/', ' ', $textContent); // Normalize spaces
            
            if (empty($textContent)) {
                Log::warning('No text extracted from Word file for ChatGPT', [
                    'file' => $fileUpload->original_name,
                    'elements_processed' => $elementCount
                ]);
                throw new \Exception('Tidak dapat mengekstrak teks dari file Word - file mungkin kosong, terproteksi, atau berformat tidak didukung');
            }
            
            Log::info('Word file converted to text for ChatGPT successfully', [
                'original_file' => $fileUpload->original_name,
                'text_length' => strlen($textContent),
                'elements_processed' => $elementCount
            ]);
            
            return [
                'type' => 'text',
                'content' => $textContent,
                'mime_type' => 'text/plain',
                'original_mime_type' => $fileUpload->mime_type,
                'extraction_method' => 'phpword',
                'elements_processed' => $elementCount
            ];
            
        } catch (\Exception $e) {
            Log::error('Error extracting text from Word file for ChatGPT', [
                'error' => $e->getMessage(),
                'file' => $fileUpload->original_name,
                'trace' => $e->getTraceAsString()
            ]);
            throw new \Exception('Gagal memproses file Word untuk ChatGPT: ' . $e->getMessage());
        }
    }

    /**
     * Hapus file
     */
    public function delete(FileUpload $fileUpload)
    {
        try {
            // Check authorization
            if ($fileUpload->user_id !== Auth::id()) {
                abort(403);
            }

            // Delete physical file
            Storage::disk('public')->delete($fileUpload->file_path);

            // Delete database record
            $fileUpload->delete();

            return response()->json([
                'success' => true,
                'message' => 'File berhasil dihapus!'
            ]);

        } catch (\Exception $e) {
            Log::error('File delete error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus file: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get file content untuk chat
     */
    public function getFileForChat(FileUpload $fileUpload, $provider)
    {
        if ($fileUpload->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$fileUpload->isCompatibleWith($provider)) {
            return response()->json([
                'error' => 'File tidak kompatibel dengan provider ' . $provider
            ], 400);
        }

        $uploadResponse = $fileUpload->upload_response;
        
        if (strtolower($provider) === 'gemini' && isset($uploadResponse['gemini'])) {
            return response()->json([
                'file_uri' => $uploadResponse['gemini']['file']['uri'],
                'mime_type' => $fileUpload->mime_type
            ]);
        }

        if (strtolower($provider) === 'chatgpt' && isset($uploadResponse['chatgpt'])) {
            return response()->json([
                'content' => $uploadResponse['chatgpt']['content'],
                'type' => $uploadResponse['chatgpt']['type'],
                'mime_type' => $fileUpload->mime_type
            ]);
        }

        return response()->json([
            'error' => 'File belum diupload ke provider ' . $provider
        ], 400);
    }
}

