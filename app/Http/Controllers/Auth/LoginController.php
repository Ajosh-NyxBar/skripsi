<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Login Controller
 * K1-K7, K16: Secure authentication implementation
 */
class LoginController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
        $this->middleware('guest')->except('logout');
    }

    /**
     * Show login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login request
     * K16, K55: Rate limiting untuk prevent brute force
     */
    public function login(LoginRequest $request)
    {
        // K16, K55: Check rate limiting
        $throttleKey = Str::lower($request->input('email')).'|'.$request->ip();
        
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            
            // K56: Log suspicious activity
            ActivityLogService::log('security', 'authentication', 'rate_limit_exceeded',
                "Rate limit exceeded for: {$request->input('email')}",
                null, ['ip' => $request->ip()], 'high');
            
            return back()->withErrors([
                'email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
            ])->withInput($request->only('email'));
        }

        // K2, K16: Attempt login dengan AuthService
        $result = $this->authService->attemptLogin(
            $request->input('email'),
            $request->input('password')
        );

        if (!$result['success']) {
            // K16: Hit rate limiter
            RateLimiter::hit($throttleKey, 60);
            
            return back()
                ->withErrors(['email' => $result['message']])
                ->withInput($request->only('email'));
        }

        // K16: Clear rate limiter on successful login
        RateLimiter::clear($throttleKey);

        // K8, K9: Regenerate session to prevent session fixation
        $request->session()->regenerate();
        
        // K8: Authenticate user
        Auth::login($result['user'], $request->boolean('remember'));

        // K11, K12: Set session expiration
        $expiresAt = $request->boolean('remember') 
            ? now()->addDays(30) 
            : now()->addMinutes(config('session.lifetime', 120));
            
        $result['user']->update([
            'current_session_id' => session()->getId(),
            'session_expires_at' => $expiresAt,
        ]);

        // K15: Redirect based on role
        return $this->redirectBasedOnRole($result['user']);
    }

    /**
     * K15: Role-based redirection
     */
    protected function redirectBasedOnRole($user)
    {
        // K15: Redirect ke dashboard berdasarkan role Spatie Permission
        // DashboardController akan handle role-based view
        return redirect()->route('dashboard')
            ->with('success', 'Login berhasil! Selamat datang, ' . $user->name);
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            // Use AuthService for logout
            $this->authService->logout($user);
        }

        // K8: Invalidate session
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }
}

