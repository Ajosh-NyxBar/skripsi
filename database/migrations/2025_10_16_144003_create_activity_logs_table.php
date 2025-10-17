<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * K33-K36: Activity logging untuk audit dan investigasi
     */
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('log_type', 50); // 'login', 'logout', 'create', 'update', 'delete', 'access'
            $table->string('module', 50); // 'absensi', 'penilaian', 'user', dll
            $table->string('action', 100);
            $table->text('description')->nullable();
            $table->text('old_values')->nullable(); // K39: Sebelum perubahan (JSON)
            $table->text('new_values')->nullable(); // K39: Setelah perubahan (JSON)
            $table->string('ip_address', 50);
            $table->string('user_agent')->nullable();
            $table->string('url')->nullable();
            $table->string('method', 10)->nullable(); // GET, POST, PUT, DELETE
            $table->enum('severity', ['low', 'medium', 'high', 'critical'])->default('low');
            $table->timestamp('created_at'); // K36: Timestamp with timezone
            
            // K34: Index untuk proteksi dan query performance
            $table->index(['user_id', 'created_at']);
            $table->index(['log_type', 'created_at']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
