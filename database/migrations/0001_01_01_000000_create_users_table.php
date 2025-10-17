<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Enhanced dengan security features K1-K72
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password'); // K6: Encrypted dengan bcrypt
            $table->string('username')->unique()->nullable();
            $table->enum('role', ['admin', 'kepala_sekolah', 'guru', 'tata_usaha'])->default('guru');
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            
            // K5, K6: Security features
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 50)->nullable();
            $table->integer('login_attempts')->default(0);
            $table->timestamp('locked_until')->nullable(); // K16: Account lockout
            $table->string('two_factor_secret')->nullable(); // K7: 2FA ready
            $table->boolean('two_factor_enabled')->default(false);
            
            // K11, K12: Session management
            $table->string('current_session_id')->nullable();
            $table->timestamp('session_expires_at')->nullable();
            
            // K5: Password reset & change tracking
            $table->timestamp('password_changed_at')->nullable();
            $table->boolean('must_change_password')->default(false);
            
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes(); // K39: Soft delete untuk audit
            
            // K15: Index untuk access control
            $table->index(['email', 'status']);
            $table->index('role');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
