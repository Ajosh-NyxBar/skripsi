<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilSaw extends Model
{
    use HasFactory;

    protected $table = 'hasil_saw';

    protected $fillable = [
        'siswa_id',
        'semester',
        'tahun_ajaran',
        'total_nilai',
        'peringkat',
        'detail_perhitungan',
        'tanggal_hitung',
        'calculated_by',
    ];

    protected $casts = [
        'total_nilai' => 'decimal:4',
        'peringkat' => 'integer',
        'tanggal_hitung' => 'datetime',
    ];

    // Relationships
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function calculator()
    {
        return $this->belongsTo(User::class, 'calculated_by');
    }

    // Accessors
    public function getDetailPerhitunganArrayAttribute()
    {
        return json_decode($this->detail_perhitungan, true);
    }
}

