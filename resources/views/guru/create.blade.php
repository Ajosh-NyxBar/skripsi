@extends('layouts.app')

@section('title', 'Tambah Guru')
@section('page-title', 'Tambah Guru Baru')
@section('page-subtitle', 'Lengkapi form untuk menambah data guru')

@section('content')
<div class="max-w-4xl">
    <form method="POST" action="{{ route('guru.store') }}" enctype="multipart/form-data" x-data="{ 
        previewPhoto: null,
        showPassword: false,
        showConfirmation: false
    }">
        @csrf

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-6 py-4">
                <h3 class="text-lg font-semibold text-white flex items-center">
                    <i class="fas fa-user-plus mr-2"></i>
                    Form Data Guru
                </h3>
            </div>

            <!-- Form Body -->
            <div class="p-6 space-y-6">
                <!-- Foto Profile -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-camera text-gray-400 mr-2"></i>Foto Profil
                    </label>
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <div x-show="!previewPhoto" class="w-32 h-32 bg-gray-100 border-2 border-dashed border-gray-300 rounded-xl flex items-center justify-center">
                                <i class="fas fa-user text-gray-400 text-4xl"></i>
                            </div>
                            <img x-show="previewPhoto" :src="previewPhoto" class="w-32 h-32 rounded-xl object-cover border-2 border-gray-200" x-cloak>
                        </div>
                        <div class="flex-1">
                            <input 
                                type="file" 
                                name="foto" 
                                id="foto"
                                accept="image/*"
                                @change="previewPhoto = URL.createObjectURL($event.target.files[0])"
                                class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-600 hover:file:bg-primary-100 cursor-pointer"
                            >
                            <p class="mt-2 text-xs text-gray-500">
                                <i class="fas fa-info-circle mr-1"></i>
                                Format: JPG, JPEG, PNG. Maksimal 2MB
                            </p>
                            @error('foto')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-6"></div>

                <!-- Data Personal -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- NIP -->
                    <div>
                        <label for="nip" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-id-card text-gray-400 mr-2"></i>NIP <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="nip" 
                            id="nip"
                            value="{{ old('nip') }}"
                            required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('nip') border-red-500 @enderror"
                            placeholder="Masukkan NIP"
                        >
                        @error('nip')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nama Guru -->
                    <div>
                        <label for="nama_guru" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user text-gray-400 mr-2"></i>Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="nama_guru" 
                            id="nama_guru"
                            value="{{ old('nama_guru') }}"
                            required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('nama_guru') border-red-500 @enderror"
                            placeholder="Masukkan nama lengkap"
                        >
                        @error('nama_guru')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-envelope text-gray-400 mr-2"></i>Email <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="email" 
                            name="email" 
                            id="email"
                            value="{{ old('email') }}"
                            required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('email') border-red-500 @enderror"
                            placeholder="nama@email.com"
                        >
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- No Telepon -->
                    <div>
                        <label for="no_telepon" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-phone text-gray-400 mr-2"></i>No. Telepon
                        </label>
                        <input 
                            type="text" 
                            name="no_telepon" 
                            id="no_telepon"
                            value="{{ old('no_telepon') }}"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('no_telepon') border-red-500 @enderror"
                            placeholder="08123456789"
                        >
                        @error('no_telepon')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jenis Kelamin -->
                    <div>
                        <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-venus-mars text-gray-400 mr-2"></i>Jenis Kelamin <span class="text-red-500">*</span>
                        </label>
                        <select 
                            name="jenis_kelamin" 
                            id="jenis_kelamin"
                            required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('jenis_kelamin') border-red-500 @enderror"
                        >
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tanggal Lahir -->
                    <div>
                        <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar text-gray-400 mr-2"></i>Tanggal Lahir
                        </label>
                        <input 
                            type="date" 
                            name="tanggal_lahir" 
                            id="tanggal_lahir"
                            value="{{ old('tanggal_lahir') }}"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('tanggal_lahir') border-red-500 @enderror"
                        >
                        @error('tanggal_lahir')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Alamat -->
                <div>
                    <label for="alamat" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>Alamat
                    </label>
                    <textarea 
                        name="alamat" 
                        id="alamat"
                        rows="3"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('alamat') border-red-500 @enderror"
                        placeholder="Masukkan alamat lengkap"
                    >{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="border-t border-gray-200 pt-6"></div>

                <!-- Password Section -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <p class="text-sm font-medium text-blue-800 mb-2">
                        <i class="fas fa-key mr-2"></i>Akun Login
                    </p>
                    <p class="text-xs text-blue-600">Password akan digunakan untuk login ke sistem</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock text-gray-400 mr-2"></i>Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input 
                                :type="showPassword ? 'text' : 'password'" 
                                name="password" 
                                id="password"
                                required
                                class="w-full px-4 py-2.5 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('password') border-red-500 @enderror"
                                placeholder="Minimal 8 karakter"
                            >
                            <button 
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                            >
                                <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock text-gray-400 mr-2"></i>Konfirmasi Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input 
                                :type="showConfirmation ? 'text' : 'password'" 
                                name="password_confirmation" 
                                id="password_confirmation"
                                required
                                class="w-full px-4 py-2.5 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                placeholder="Ulangi password"
                            >
                            <button 
                                type="button"
                                @click="showConfirmation = !showConfirmation"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                            >
                                <i :class="showConfirmation ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Password Requirements -->
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <p class="text-xs font-medium text-gray-700 mb-2">
                        <i class="fas fa-info-circle mr-1"></i>Syarat Password:
                    </p>
                    <ul class="text-xs text-gray-600 space-y-1 ml-5 list-disc">
                        <li>Minimal 8 karakter</li>
                        <li>Mengandung huruf besar (A-Z)</li>
                        <li>Mengandung huruf kecil (a-z)</li>
                        <li>Mengandung angka (0-9)</li>
                        <li>Mengandung simbol (@$!%*?&#)</li>
                    </ul>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-end space-x-3">
                <a href="{{ route('guru.index') }}" 
                   class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition font-medium">
                    <i class="fas fa-times mr-2"></i>Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2.5 bg-gradient-to-r from-primary-600 to-primary-700 text-white rounded-lg hover:from-primary-700 hover:to-primary-800 transition font-medium shadow-lg hover:shadow-xl">
                    <i class="fas fa-save mr-2"></i>Simpan Data
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
