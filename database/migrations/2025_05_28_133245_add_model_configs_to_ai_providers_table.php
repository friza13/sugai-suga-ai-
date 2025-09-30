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
        Schema::table('ai_providers', function (Blueprint $table) {
            $table->json('available_models')->nullable(); // Daftar model yang tersedia
            $table->string('default_model')->nullable(); // Model default yang digunakan
            $table->json('model_configs')->nullable(); // Konfigurasi untuk setiap model
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ai_providers', function (Blueprint $table) {
            $table->dropColumn(['available_models', 'default_model', 'model_configs']);
        });
    }
};
