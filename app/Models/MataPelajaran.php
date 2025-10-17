<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MataPelajaran extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'mata_pelajaran';

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'deskripsi',
        'kkm',
        'status',
    ];

    protected $casts = [
        'kkm' => 'integer',
    ];

    // Relationships
    public function penilaian()
    {
        return $this->hasMany(PenilaianSiswa::class);
    }
}

