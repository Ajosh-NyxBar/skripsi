<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoginAttempt extends Model
{
    use HasFactory;

    protected $table = 'login_attempts';

    public $timestamps = false; // Using custom timestamps

    protected $fillable = [
        'email',
        'ip_address',
        'user_agent',
        'success',
        'failure_reason',
        'attempts_count',
        'last_attempt_at',
        'blocked_until',
        'created_at',
    ];

    protected $casts = [
        'success' => 'boolean',
        'attempts_count' => 'integer',
        'last_attempt_at' => 'datetime',
        'blocked_until' => 'datetime',
        'created_at' => 'datetime',
    ];
}

