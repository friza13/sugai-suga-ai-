<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('file_uploads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('original_name'); // Nama file asli
            $table->string('file_name'); // Nama file yang disimpan
            $table->string('file_path'); // Path file di storage
            $table->string('file_type'); // image, document, audio, video
            $table->string('mime_type'); // image/jpeg, application/pdf, etc
            $table->bigInteger('file_size'); // Ukuran file dalam bytes
            $table->string('hash')->nullable(); // Hash file untuk verifikasi
            $table->json('metadata')->nullable(); // Metadata tambahan (dimensi gambar, durasi video, dll)
            $table->string('external_file_id')->nullable(); // ID file di provider eksternal (Gemini Files API)
            $table->string('external_uri')->nullable(); // URI file di provider eksternal
            $table->timestamp('expires_at')->nullable(); // Kapan file akan expired
            $table->boolean('is_processed')->default(false); // Apakah file sudah diproses
            $table->timestamps();
            
            $table->index(['user_id', 'file_type']);
            $table->index('hash');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('file_uploads');
    }
};
