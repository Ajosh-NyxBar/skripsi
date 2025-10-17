<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AbsensiGuru extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'absensi_guru';

    protected $fillable = [
        'guru_id',
        'qr_code_id',
        'tanggal',
        'waktu_absen',
        'jenis',
        'status',
        'keterangan',
        'lokasi_absen',
        'is_manual',
        'created_by',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'waktu_absen' => 'datetime',
        'is_manual' => 'boolean',
    ];

    // Relationships
    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function qrCode()
    {
        return $this->belongsTo(QrCode::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

