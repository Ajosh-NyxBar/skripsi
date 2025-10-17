<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * K16, K54, K55, K56: Tracking login attempts untuk deteksi serangan brute force
     */
    public function up(): void
    {
        Schema::create('login_attempts', function (Blueprint $table) {
            $table->id();
            $table->string('email')->nullable();
            $table->string('ip_address', 50);
            $table->string('user_agent')->nullable();
            $table->boolean('success')->default(false);
            $table->string('failure_reason')->nullable();
            $table->integer('attempts_count')->default(1);
            $table->timestamp('last_attempt_at');
            $table->timestamp('blocked_until')->nullable(); // K16: Temporary block
            $table->timestamp('created_at');
            
            // K16, K56: Index untuk monitoring dan alerting
            $table->index(['ip_address', 'created_at']);
            $table->index(['email', 'success', 'created_at']);
            $table->index('blocked_until');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('login_attempts');
    }
};
