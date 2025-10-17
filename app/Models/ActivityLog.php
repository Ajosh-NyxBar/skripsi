<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $table = 'activity_logs';

    public $timestamps = false; // Using only created_at

    protected $fillable = [
        'user_id',
        'log_type',
        'module',
        'action',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'url',
        'method',
        'severity',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessors
    public function getOldValuesArrayAttribute()
    {
        return $this->old_values ? json_decode($this->old_values, true) : null;
    }

    public function getNewValuesArrayAttribute()
    {
        return $this->new_values ? json_decode($this->new_values, true) : null;
    }
}

