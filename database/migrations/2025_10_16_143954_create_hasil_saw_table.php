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
        Schema::create('hasil_saw', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->string('semester', 20);
            $table->string('tahun_ajaran', 20);
            $table->decimal('total_nilai', 10, 4); // Hasil perhitungan SAW
            $table->integer('peringkat')->nullable(); // Ranking siswa
            $table->text('detail_perhitungan')->nullable(); // K69: Dokumentasi perhitungan (JSON)
            $table->timestamp('tanggal_hitung');
            $table->foreignId('calculated_by')->constrained('users'); // User yang melakukan perhitungan
            $table->timestamps();
            
            // K53: Unique constraint
            $table->unique(['siswa_id', 'semester', 'tahun_ajaran'], 'unique_hasil_saw');
            
            // Index untuk sorting dan filtering
            $table->index(['semester', 'tahun_ajaran', 'peringkat']);
            $table->index('total_nilai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_saw');
    }
};
