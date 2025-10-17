<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

/**
 * User Model with Security Features (K1-K72)
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens, HasRoles, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     * K19-K22: Input validation akan dilakukan di FormRequest
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'role',
        'status',
        'last_login_at',
        'last_login_ip',
        'two_factor_enabled',
        'password_changed_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     * K32: Tidak mencantumkan informasi sensitif dalam log/response
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'current_session_id',
    ];

    /**
     * Get the attributes that should be cast.
     * K36: Proper datetime handling dengan timezone
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // K6: Password hashing
            'last_login_at' => 'datetime',
            'locked_until' => 'datetime',
            'session_expires_at' => 'datetime',
            'password_changed_at' => 'datetime',
            'two_factor_enabled' => 'boolean',
            'must_change_password' => 'boolean',
            'login_attempts' => 'integer',
        ];
    }

    /**
     * K16: Check if account is locked
     */
    public function isLocked(): bool
    {
        return $this->locked_until && $this->locked_until->isFuture();
    }

    /**
     * K16: Increment login attempts
     */
    public function incrementLoginAttempts(): void
    {
        $this->increment('login_attempts');
        
        // K16: Lock account after 5 failed attempts
        if ($this->login_attempts >= 5) {
            $this->locked_until = now()->addMinutes(30);
            $this->save();
        }
    }

    /**
     * K16: Reset login attempts on successful login
     */
    public function resetLoginAttempts(): void
    {
        $this->update([
            'login_attempts' => 0,
            'locked_until' => null,
        ]);
    }

    /**
     * K11: Check if session is expired
     */
    public function isSessionExpired(): bool
    {
        return $this->session_expires_at && $this->session_expires_at->isPast();
    }

    // Relationships
    public function guru()
    {
        return $this->hasOne(Guru::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function loginAttempts()
    {
        return $this->hasMany(LoginAttempt::class, 'email', 'email');
    }
}
