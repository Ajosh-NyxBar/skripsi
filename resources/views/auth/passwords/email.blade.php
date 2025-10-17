@extends('layouts.auth')

@section('title', 'Lupa Password')
@section('page-subtitle', 'Reset Password Anda')

@section('content')
<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Lupa Password?</h2>
        <p class="text-gray-600 text-sm mt-1">Masukkan email Anda untuk reset password</p>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-envelope text-gray-400 mr-2"></i>Email
            </label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                value="{{ old('email') }}"
                required 
                autofocus
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition @error('email') border-red-500 @enderror"
                placeholder="nama@email.com"
            >
            @error('email')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
            <p class="mt-2 text-xs text-gray-500">
                <i class="fas fa-info-circle mr-1"></i>Kami akan mengirim link reset password ke email Anda
            </p>
        </div>

        <!-- Submit Button -->
        <button 
            type="submit"
            class="w-full bg-gradient-to-r from-primary-600 to-primary-700 text-white py-3 rounded-lg font-medium hover:from-primary-700 hover:to-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition duration-200 shadow-lg hover:shadow-xl"
        >
            <i class="fas fa-paper-plane mr-2"></i>Kirim Link Reset Password
        </button>

        <!-- Back to Login -->
        <div class="text-center">
            <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-primary-600 transition">
                <i class="fas fa-arrow-left mr-1"></i>Kembali ke Login
            </a>
        </div>
    </form>
</div>
@endsection

@section('footer-links')
    <p>&copy; {{ date('Y') }} SMPN 4 Purwakarta. All rights reserved.</p>
@endsection
