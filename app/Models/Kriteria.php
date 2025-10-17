<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kriteria extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kriteria';

    protected $fillable = [
        'kode_kriteria',
        'nama_kriteria',
        'bobot',
        'tipe',
        'deskripsi',
        'status',
    ];

    protected $casts = [
        'bobot' => 'decimal:2',
    ];

    // Relationships
    public function penilaian()
    {
        return $this->hasMany(PenilaianSiswa::class);
    }
}

