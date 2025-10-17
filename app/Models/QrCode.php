<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QrCode extends Model
{
    use HasFactory;

    protected $table = 'qr_codes';

    protected $fillable = [
        'code',
        'type',
        'tanggal_berlaku',
        'berlaku_dari',
        'berlaku_sampai',
        'encrypted_data',
        'is_active',
        'max_usage',
        'used_count',
        'created_by',
    ];

    protected $casts = [
        'tanggal_berlaku' => 'date',
        'berlaku_dari' => 'datetime',
        'berlaku_sampai' => 'datetime',
        'is_active' => 'boolean',
        'max_usage' => 'integer',
        'used_count' => 'integer',
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function absensi()
    {
        return $this->hasMany(AbsensiGuru::class);
    }
}

