<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Hash, Password, Validator};
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

class PasswordResetController extends Controller
{
    /**
     * Display the form to request a password reset link
     */
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }
    
    /**
     * Send a reset link to the given user
     * K5: Password reset functionality
     * K16: Rate limiting
     */
    public function sendResetLinkEmail(Request $request)
    {
        // K19-K25: Validation
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.exists' => 'Email tidak terdaftar',
        ]);
        
        // K16: Rate limiting - max 3 attempts per 10 minutes
        $recentAttempts = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('created_at', '>', Carbon::now()->subMinutes(10))
            ->count();
        
        if ($recentAttempts >= 3) {
            return back()->withErrors([
                'email' => 'Terlalu banyak permintaan. Silakan coba lagi dalam 10 menit.'
            ]);
        }
        
        // Send password reset link
        $status = Password::sendResetLink(
            $request->only('email')
        );
        
        // K33: Log reset request
        ActivityLogService::log(
            'security',
            'Password',
            'reset_request',
            "Password reset diminta untuk email: {$request->email}",
            null,
            ['email' => $request->email, 'status' => $status]
        );
        
        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Link reset password telah dikirim ke email Anda.');
        }
        
        return back()->withErrors(['email' => 'Gagal mengirim link reset password.']);
    }
    
    /**
     * Display the password reset view for the given token
     */
    public function showResetForm(Request $request)
    {
        $token = $request->route('token');
        $email = $request->email;
        
        return view('auth.passwords.reset', compact('token', 'email'));
    }
    
    /**
     * Reset the given user's password
     * K5: Secure password reset
     * K6: Password hashing
     */
    public function reset(Request $request)
    {
        // K19-K25: Validation
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]+$/',
            ],
        ], [
            'token.required' => 'Token reset tidak valid',
            'email.required' => 'Email wajib diisi',
            'email.exists' => 'Email tidak terdaftar',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol',
        ]);
        
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }
        
        // Attempt to reset the user's password
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                // K6: Hash password dengan bcrypt
                $user->forceFill([
                    'password' => Hash::make($password),
                    'password_changed_at' => now(),
                    'must_change_password' => false,
                    'remember_token' => Str::random(60),
                ])->save();
                
                // K7: Reset login attempts
                $user->login_attempts = 0;
                $user->locked_until = null;
                $user->save();
                
                // K33: Log password reset
                ActivityLogService::log(
                    'security',
                    'Password',
                    'reset_success',
                    "Password berhasil direset untuk user: {$user->email}",
                    null,
                    ['user_id' => $user->id, 'email' => $user->email]
                );
                
                // Fire password reset event
                event(new PasswordReset($user));
            }
        );
        
        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Password Anda berhasil direset. Silakan login dengan password baru.');
        }
        
        // K33: Log failed reset
        ActivityLogService::log(
            'security',
            'Password',
            'reset_failed',
            "Gagal reset password untuk email: {$request->email}",
            null,
            ['email' => $request->email, 'status' => $status]
        );
        
        return back()->withErrors(['email' => 'Token reset tidak valid atau sudah kadaluarsa.']);
    }
    
    /**
     * Show change password form (for logged in users)
     * K4: User can change their own password
     */
    public function showChangePasswordForm()
    {
        return view('auth.passwords.change');
    }
    
    /**
     * Change password for logged in user
     * K4: Secure password change
     */
    public function changePassword(Request $request)
    {
        $user = auth()->user();
        
        // K19-K25: Validation
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]+$/',
            ],
        ], [
            'current_password.required' => 'Password lama wajib diisi',
            'password.required' => 'Password baru wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'password.different' => 'Password baru harus berbeda dengan password lama',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol',
        ]);
        
        if ($validator->fails()) {
            return back()->withErrors($validator);
        }
        
        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai']);
        }
        
        DB::beginTransaction();
        
        try {
            // K6: Update password with hash
            $user->password = Hash::make($request->password);
            $user->password_changed_at = now();
            $user->must_change_password = false;
            $user->remember_token = Str::random(60);
            $user->save();
            
            DB::commit();
            
            // K33: Log password change
            ActivityLogService::log(
                'security',
                'Password',
                'change_success',
                "User mengganti password: {$user->email}",
                null,
                ['user_id' => $user->id]
            );
            
            return redirect()
                ->route('dashboard')
                ->with('success', 'Password berhasil diubah');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // K37: Error logging
            ActivityLogService::log(
                'error',
                'Password',
                'change_failed',
                "Gagal mengganti password: {$e->getMessage()}",
                null,
                ['user_id' => $user->id, 'error' => $e->getMessage()]
            );
            
            return back()->withErrors(['error' => 'Gagal mengganti password. Silakan coba lagi.']);
        }
    }
}
