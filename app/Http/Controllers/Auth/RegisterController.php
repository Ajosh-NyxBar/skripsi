<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Services\{ActivityLogService, AuthService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Hash, Validator};
use Illuminate\Auth\Events\Registered;
use App\Http\Controllers\Controller;

class RegisterController extends Controller
{
    /**
     * Show the registration form
     * K17: Only admin can register new users
     */
    public function showRegistrationForm()
    {
        // K15: Authorization - Only admin can access register page
        $this->authorize('create', User::class);
        
        return view('auth.register');
    }
    
    /**
     * Handle a registration request
     * K1-K7: Password & authentication security
     * K15: Role-based registration (admin only)
     * K19-K25: Input validation
     */
    public function register(Request $request)
    {
        // K15: Authorization - Only admin can register users
        $this->authorize('create', User::class);
        
        // K19-K25: Comprehensive validation
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]+$/',
            ],
            'role' => 'required|string|in:admin,kepala_sekolah,guru,tata_usaha',
        ], [
            // K30: Custom error messages
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol',
            'role.required' => 'Role wajib dipilih',
            'role.in' => 'Role tidak valid',
        ]);
        
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }
        
        DB::beginTransaction();
        
        try {
            // K6: Hash password dengan bcrypt
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'email_verified_at' => now(), // Auto-verify since admin created
                'password_changed_at' => now(),
                'must_change_password' => false,
                'is_active' => true,
            ]);
            
            // K15: Assign role
            $user->assignRole($request->role);
            
            DB::commit();
            
            // K33: Log user creation
            ActivityLogService::log(
                'create',
                'User',
                'register',
                "User baru didaftarkan: {$user->name} ({$user->email}) dengan role {$request->role}",
                null,
                [
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $request->role,
                ]
            );
            
            // Fire registered event
            event(new Registered($user));
            
            return redirect()
                ->route('admin.users.index')
                ->with('success', "User {$user->name} berhasil didaftarkan dengan role {$request->role}");
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // K37: Error logging
            ActivityLogService::log(
                'error',
                'User',
                'register_failed',
                "Gagal mendaftarkan user: {$e->getMessage()}",
                null,
                [
                    'email' => $request->email,
                    'error' => $e->getMessage(),
                ]
            );
            
            return back()
                ->withErrors(['error' => 'Gagal mendaftarkan user. Silakan coba lagi.'])
                ->withInput($request->except('password', 'password_confirmation'));
        }
    }
}
