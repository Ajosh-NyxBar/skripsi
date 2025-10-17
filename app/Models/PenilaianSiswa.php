<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PenilaianSiswa extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'penilaian_siswa';

    protected $fillable = [
        'siswa_id',
        'mata_pelajaran_id',
        'kriteria_id',
        'nilai',
        'semester',
        'tahun_ajaran',
        'guru_id',
        'catatan',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
    ];

    // Relationships
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class);
    }

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}

