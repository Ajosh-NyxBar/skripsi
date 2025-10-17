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
        Schema::create('qr_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 255)->unique(); // K29: Random generated code
            $table->string('type', 50); // 'absensi_masuk', 'absensi_keluar'
            $table->date('tanggal_berlaku');
            $table->timestamp('berlaku_dari');
            $table->timestamp('berlaku_sampai');
            $table->text('encrypted_data'); // K26-K27: Encrypted QR data
            $table->boolean('is_active')->default(true);
            $table->integer('max_usage')->default(1); // K14: Proteksi duplikasi
            $table->integer('used_count')->default(0);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            // K10, K12: Index untuk validasi dan keamanan
            $table->index(['code', 'is_active']);
            $table->index('tanggal_berlaku');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qr_codes');
    }
};
