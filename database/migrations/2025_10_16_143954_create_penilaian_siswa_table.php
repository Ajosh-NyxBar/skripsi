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
        Schema::create('penilaian_siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajaran')->onDelete('cascade');
            $table->foreignId('kriteria_id')->constrained('kriteria')->onDelete('cascade');
            $table->decimal('nilai', 5, 2); // K21, K53: Validasi range 0-100
            $table->string('semester', 20); // Ganjil/Genap atau custom
            $table->string('tahun_ajaran', 20); // Contoh: 2024/2025
            $table->foreignId('guru_id')->constrained('guru'); // Guru yang menilai
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // K53: Unique constraint untuk mencegah duplikasi penilaian
            $table->unique(['siswa_id', 'mata_pelajaran_id', 'kriteria_id', 'semester', 'tahun_ajaran'], 'unique_penilaian');
            
            // Index untuk performance
            $table->index(['siswa_id', 'semester', 'tahun_ajaran']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian_siswa');
    }
};
