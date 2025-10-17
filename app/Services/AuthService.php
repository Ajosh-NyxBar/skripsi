<?php

namespace App\Services;

use App\Models\User;
use App\Models\LoginAttempt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request;

/**
 * Authentication Service
 * K1-K7, K16: Secure authentication dengan proteksi brute force
 */
class AuthService
{
    /**
     * K2: Server-side password verification
     * K16: Rate limiting untuk login attempts
     */
    public function attemptLogin(string $email, string $password): array
    {
        // K16: Check if IP is blocked
        if ($this->isIpBlocked(Request::ip())) {
            $this->logLoginAttempt($email, false, 'IP blocked due to too many attempts');
            
            return [
                'success' => false,
                'message' => 'Terlalu banyak percobaan login. Silakan coba lagi dalam 30 menit.',
                'blocked' => true,
            ];
        }

        // Find user
        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->logLoginAttempt($email, false, 'User not found');
            return [
                'success' => false,
                'message' => 'Email atau password salah.', // K30: Generic error message
            ];
        }

        // K15: Check account status
        if ($user->status !== 'active') {
            $this->logLoginAttempt($email, false, 'Account inactive');
            ActivityLogService::log('login', 'authentication', 'login_attempt_inactive', 
                "Login attempt for inactive account: {$email}", null, null, 'medium');
            
            return [
                'success' => false,
                'message' => 'Akun Anda tidak aktif. Hubungi administrator.',
            ];
        }

        // K16: Check if account is locked
        if ($user->isLocked()) {
            $this->logLoginAttempt($email, false, 'Account locked');
            return [
                'success' => false,
                'message' => 'Akun Anda terkunci. Silakan coba lagi nanti.',
                'locked_until' => $user->locked_until,
            ];
        }

        // K2: Verify password
        if (!Hash::check($password, $user->password)) {
            $user->incrementLoginAttempts();
            $this->logLoginAttempt($email, false, 'Invalid password');
            
            // K56: Alert on multiple failed attempts
            if ($user->login_attempts >= 3) {
                ActivityLogService::log('security', 'authentication', 'multiple_failed_logins',
                    "Multiple failed login attempts for: {$email}", null, 
                    ['attempts' => $user->login_attempts], 'high');
            }

            return [
                'success' => false,
                'message' => 'Email atau password salah.',
                'attempts_remaining' => max(0, 5 - $user->login_attempts),
            ];
        }

        // K16: Reset login attempts on successful login
        $user->resetLoginAttempts();
        
        // Update last login info
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => Request::ip(),
        ]);

        $this->logLoginAttempt($email, true, 'Login successful');
        
        // K33: Log successful login
        ActivityLogService::log('login', 'authentication', 'login_success',
            "User logged in: {$email}");

        // K54: Check for unusual activity
        ActivityLogService::checkUnusualActivity($user->id);

        return [
            'success' => true,
            'user' => $user,
            'message' => 'Login berhasil.',
        ];
    }

    /**
     * K16: Check if IP is temporarily blocked
     */
    private function isIpBlocked(string $ip): bool
    {
        $recentAttempts = LoginAttempt::where('ip_address', $ip)
            ->where('success', false)
            ->where('created_at', '>=', now()->subMinutes(30))
            ->count();

        return $recentAttempts >= 10; // K16: Block after 10 failed attempts from same IP
    }

    /**
     * K33: Log login attempt
     */
    private function logLoginAttempt(string $email, bool $success, ?string $reason = null): void
    {
        LoginAttempt::create([
            'email' => $email,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'success' => $success,
            'failure_reason' => $reason,
            'last_attempt_at' => now(),
            'created_at' => now(),
        ]);
    }

    /**
     * Logout user
     */
    public function logout(User $user): void
    {
        // K33: Log logout
        ActivityLogService::log('logout', 'authentication', 'logout',
            "User logged out: {$user->email}");

        // K12: Clear session data
        $user->update([
            'current_session_id' => null,
            'session_expires_at' => null,
        ]);
    }
}
