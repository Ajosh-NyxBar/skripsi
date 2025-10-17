<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Guest Routes (Auth)
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return redirect()->route('login');
    });
    
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    // Password Reset Routes
    Route::get('/password/reset', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/password/email', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/password/reset/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/password/reset', [PasswordResetController::class, 'reset'])->name('password.update');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Change Password
    Route::get('/password/change', [PasswordResetController::class, 'showChangePasswordForm'])->name('password.change.form');
    Route::post('/password/change', [PasswordResetController::class, 'changePassword'])->name('password.change');
    
    // Profile Routes (placeholder)
    Route::get('/profile', function () {
        return view('profile.edit');
    })->name('profile.edit');
    
    // Guru Management
    Route::resource('guru', App\Http\Controllers\GuruController::class);
    Route::get('guru/export/excel', [App\Http\Controllers\GuruController::class, 'export'])->name('guru.export');
    
    // Siswa Management
    Route::resource('siswa', App\Http\Controllers\SiswaController::class);
    Route::get('siswa/export/excel', [App\Http\Controllers\SiswaController::class, 'export'])->name('siswa.export');
    
    // Penilaian Management
    Route::get('penilaian', [App\Http\Controllers\PenilaianSiswaController::class, 'index'])->name('penilaian.index');
    Route::get('penilaian/create-single', [App\Http\Controllers\PenilaianSiswaController::class, 'createSingle'])->name('penilaian.create-single');
    Route::get('penilaian/create-batch', [App\Http\Controllers\PenilaianSiswaController::class, 'createBatch'])->name('penilaian.create-batch');
    Route::post('penilaian/store-single', [App\Http\Controllers\PenilaianSiswaController::class, 'storeSingle'])->name('penilaian.store-single');
    Route::post('penilaian/store-batch', [App\Http\Controllers\PenilaianSiswaController::class, 'storeBatch'])->name('penilaian.store-batch');
    Route::put('penilaian/{penilaian}', [App\Http\Controllers\PenilaianSiswaController::class, 'update'])->name('penilaian.update');
    Route::delete('penilaian/{penilaian}', [App\Http\Controllers\PenilaianSiswaController::class, 'destroy'])->name('penilaian.destroy');
});
