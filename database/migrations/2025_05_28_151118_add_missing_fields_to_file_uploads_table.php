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
        Schema::table('file_uploads', function (Blueprint $table) {
            $table->string('provider_compatibility')->default('none')->after('file_size'); // Kompatibilitas provider
            $table->json('upload_response')->nullable()->after('provider_compatibility'); // Response dari upload ke provider
            $table->string('status')->default('pending')->after('upload_response'); // Status upload
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('file_uploads', function (Blueprint $table) {
            $table->dropColumn(['provider_compatibility', 'upload_response', 'status']);
        });
    }
};
