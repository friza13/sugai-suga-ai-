<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'chat_id',
        'content',
        'role',
        'file_attachments',
        'has_files',
    ];

    protected $casts = [
        'file_attachments' => 'array',
        'has_files' => 'boolean',
    ];

    public function chat(): BelongsTo
    {
        return $this->belongsTo(Chat::class);
    }

    /**
     * Mendapatkan file uploads yang attached ke message ini
     */
    public function getFileUploads()
    {
        if (empty($this->file_attachments)) {
            return collect();
        }

        return FileUpload::whereIn('id', $this->file_attachments)->get();
    }

    /**
     * Attach file ke message
     */
    public function attachFile($fileId)
    {
        $attachments = $this->file_attachments ?: [];
        
        if (!in_array($fileId, $attachments)) {
            $attachments[] = $fileId;
            $this->update([
                'file_attachments' => $attachments,
                'has_files' => true
            ]);
        }
    }

    /**
     * Detach file dari message
     */
    public function detachFile($fileId)
    {
        $attachments = $this->file_attachments ?: [];
        $attachments = array_values(array_filter($attachments, fn($id) => $id != $fileId));
        
        $this->update([
            'file_attachments' => $attachments,
            'has_files' => count($attachments) > 0
        ]);
    }

    /**
     * Cek apakah message memiliki attachments
     */
    public function hasAttachments()
    {
        return $this->has_files && !empty($this->file_attachments);
    }

    /**
     * Mendapatkan attachment berdasarkan tipe
     */
    public function getAttachmentsByType($type)
    {
        return $this->getFileUploads()->where('file_type', $type);
    }

    /**
     * Mendapatkan gambar yang diattach
     */
    public function getImages()
    {
        return $this->getAttachmentsByType('image');
    }

    /**
     * Mendapatkan dokumen yang diattach
     */
    public function getDocuments()
    {
        return $this->getAttachmentsByType('document');
    }

    /**
     * Mendapatkan file audio yang diattach
     */
    public function getAudioFiles()
    {
        return $this->getAttachmentsByType('audio');
    }

    /**
     * Mendapatkan file video yang diattach
     */
    public function getVideoFiles()
    {
        return $this->getAttachmentsByType('video');
    }

    /**
     * Format content dengan styling yang proper untuk markdown, tabel, dan code
     */
    public function getFormattedContentAttribute()
    {
        $content = $this->content;
        
        // Escape HTML untuk user messages
        if ($this->role === 'user') {
            return nl2br(e($content));
        }
        
        // Format AI responses
        return $this->formatAiContent($content);
    }

    /**
     * Format AI content with proper styling
     */
    private function formatAiContent($content)
    {
        $codeBlockCounter = 0;
        $codeBlocks = [];
        
        // LANGKAH 1: Ekstrak dan lindungi semua code blocks dengan placeholder
        $content = preg_replace_callback('/```\s*(\w+)?\s*\n?([\s\S]*?)\n?```/s', function($matches) use (&$codeBlockCounter, &$codeBlocks) {
            $codeBlockCounter++;
            $language = !empty($matches[1]) ? $matches[1] : 'text';
            $code = htmlspecialchars(trim($matches[2]));
            $codeId = 'code-' . uniqid();
            
            $placeholder = '[[CODE_BLOCK_' . $codeBlockCounter . ']]';
            $codeBlocks[$placeholder] = '<div class="code-block-container">
                <div class="code-header">
                    <span class="code-language">' . $codeBlockCounter . '. ' . ucfirst($language) . '</span>
                    <div class="code-actions">
                        <button onclick="copyCode(\'' . $codeId . '\')" class="copy-btn" title="Salin kode">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                            Copy
                        </button>
                    </div>
                </div>
                <pre class="code-content"><code id="' . $codeId . '">' . $code . '</code></pre>
            </div>';
            
            return $placeholder;
        }, $content);

        // LANGKAH 2: Proses formatting lainnya pada content yang sudah tidak ada code blocks
        // Handle inline code
        $content = preg_replace('/`([^`]+)`/', '<code class="inline-code">$1</code>', $content);

        // Handle tables - improved regex untuk menangani tabel markdown
        $content = preg_replace_callback('/\n\|(.+)\|\n\|[\s\-\|:]+\|\n((?:\|.+\|\n?)+)/m', function($matches) {
            $header = $matches[1];
            $rows = $matches[2];
            
            // Parse header
            $headerCells = array_map('trim', explode('|', trim($header, '|')));
            
            // Parse rows
            $dataRows = [];
            $rowLines = explode("\n", trim($rows));
            foreach ($rowLines as $row) {
                if (trim($row)) {
                    $cells = array_map('trim', explode('|', trim($row, '|')));
                    $dataRows[] = $cells;
                }
            }
            
            $tableHtml = '<div class="table-container my-4 overflow-x-auto border rounded-lg">
                <table class="min-w-full bg-white border-collapse">
                    <thead class="bg-gray-50">
                        <tr>';
            
            foreach ($headerCells as $cell) {
                $tableHtml .= '<th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">' . htmlspecialchars($cell) . '</th>';
            }
            
            $tableHtml .= '</tr></thead><tbody class="divide-y divide-gray-200">';
            
            foreach ($dataRows as $index => $row) {
                $rowClass = $index % 2 === 0 ? 'bg-white' : 'bg-gray-50';
                $tableHtml .= '<tr class="' . $rowClass . '">';
                foreach ($row as $cell) {
                    $tableHtml .= '<td class="px-4 py-3 text-sm text-gray-900 border-b">' . htmlspecialchars($cell) . '</td>';
                }
                $tableHtml .= '</tr>';
            }
            
            $tableHtml .= '</tbody></table></div>';
            
            return $tableHtml;
        }, $content);

        // Handle bold text
        $content = preg_replace('/\*\*([^*]+)\*\*/', '<strong class="font-semibold text-gray-900">$1</strong>', $content);

        // LANGKAH 3: Restore code blocks dari placeholder
        foreach ($codeBlocks as $placeholder => $codeBlockHtml) {
            $content = str_replace($placeholder, $codeBlockHtml, $content);
        }

        // TERAKHIR: Handle line breaks - tapi hindari merusak HTML tags
        // Hanya convert \n yang tidak ada di dalam HTML tags
        $content = preg_replace('/\n(?![^<]*>)/', '<br>', $content);

        return $content;
    }
}
