@extends('layouts.app')

@section('title', 'Dashboard Guru')
@section('page-title', 'Dashboard Guru')
@section('page-subtitle', 'Selamat datang, {{ auth()->user()->name }}')

@section('content')
<!-- Welcome Card -->
<div class="bg-gradient-to-r from-primary-600 to-primary-700 rounded-xl shadow-lg p-8 text-white mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-bold mb-2">Selamat Datang Kembali!</h2>
            <p class="text-primary-100 text-lg">{{ now()->format('l, d F Y') }}</p>
        </div>
        <div class="hidden md:block">
            <i class="fas fa-chalkboard-teacher text-8xl opacity-20"></i>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <!-- Absensi Hari Ini -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg">
                <i class="fas fa-calendar-check text-white text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600 mb-1">Status Absensi</p>
                @if($sudahAbsenHariIni)
                    <p class="text-2xl font-bold text-green-600">Sudah Absen</p>
                    <p class="text-xs text-gray-500">{{ $jamAbsen }}</p>
                @else
                    <p class="text-2xl font-bold text-orange-600">Belum Absen</p>
                    <p class="text-xs text-gray-500">Scan QR Code</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Total Absensi Bulan Ini -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                <i class="fas fa-chart-line text-white text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600 mb-1">Kehadiran Bulan Ini</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalAbsensiBulanIni }} Hari</p>
                <p class="text-xs text-gray-500">dari {{ $totalHariKerja }} hari kerja</p>
            </div>
        </div>
    </div>

    <!-- Persentase Kehadiran -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                <i class="fas fa-percentage text-white text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600 mb-1">Persentase Kehadiran</p>
                <p class="text-2xl font-bold text-gray-800">{{ $persentaseKehadiran }}%</p>
                <p class="text-xs text-gray-500">Bulan {{ now()->format('F') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- QR Scanner Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-6">
            <i class="fas fa-qrcode text-primary-600 mr-2"></i>
            Scan QR Code Absensi
        </h3>
        
        @if(!$sudahAbsenHariIni)
            <div class="text-center py-8">
                <div class="w-24 h-24 bg-primary-100 rounded-2xl mx-auto mb-4 flex items-center justify-center">
                    <i class="fas fa-qrcode text-primary-600 text-5xl"></i>
                </div>
                <p class="text-gray-600 mb-6">Scan QR Code untuk melakukan absensi hari ini</p>
                <a href="{{ route('absensi-guru.scan') }}" 
                   class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-primary-600 to-primary-700 text-white rounded-lg hover:from-primary-700 hover:to-primary-800 transition font-medium shadow-lg hover:shadow-xl">
                    <i class="fas fa-camera mr-2"></i>
                    Buka Scanner
                </a>
            </div>
        @else
            <div class="text-center py-8">
                <div class="w-24 h-24 bg-green-100 rounded-2xl mx-auto mb-4 flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-5xl"></i>
                </div>
                <p class="text-green-600 font-semibold text-lg mb-2">Anda sudah absen hari ini!</p>
                <p class="text-gray-600 mb-6">Absen pada: {{ $jamAbsen }}</p>
                <a href="{{ route('absensi-guru.index') }}" 
                   class="inline-flex items-center px-6 py-3 border-2 border-primary-600 text-primary-600 rounded-lg hover:bg-primary-50 transition font-medium">
                    <i class="fas fa-history mr-2"></i>
                    Lihat Riwayat Absensi
                </a>
            </div>
        @endif
    </div>

    <!-- Riwayat Absensi Terakhir -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-history text-primary-600 mr-2"></i>
                Riwayat Absensi
            </h3>
            <a href="{{ route('absensi-guru.index') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="space-y-3">
            @forelse($riwayatAbsensi as $absen)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar text-primary-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">
                                {{ \Carbon\Carbon::parse($absen->tanggal)->format('d F Y') }}
                            </p>
                            <p class="text-xs text-gray-500">{{ $absen->jam_masuk }}</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-full">
                        <i class="fas fa-check mr-1"></i>Hadir
                    </span>
                </div>
            @empty
                <div class="text-center py-8">
                    <i class="fas fa-inbox text-gray-300 text-4xl mb-3"></i>
                    <p class="text-gray-500 text-sm">Belum ada riwayat absensi</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Info Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
    <!-- Informasi Profil -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-user text-primary-600 mr-2"></i>
            Informasi Profil
        </h3>
        @if($guruData)
            <div class="space-y-3">
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-600">NIP</span>
                    <span class="text-sm font-medium text-gray-800">{{ $guruData->nip }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-600">Nama</span>
                    <span class="text-sm font-medium text-gray-800">{{ $guruData->nama_guru }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-600">Email</span>
                    <span class="text-sm font-medium text-gray-800">{{ $guruData->email }}</span>
                </div>
                <div class="flex justify-between py-2">
                    <span class="text-sm text-gray-600">No. Telepon</span>
                    <span class="text-sm font-medium text-gray-800">{{ $guruData->no_telepon ?? '-' }}</span>
                </div>
            </div>
            <a href="{{ route('guru.show', $guruData->id) }}" 
               class="mt-4 block text-center px-4 py-2 border border-primary-600 text-primary-600 rounded-lg hover:bg-primary-50 transition font-medium">
                <i class="fas fa-eye mr-2"></i>Lihat Profil Lengkap
            </a>
        @else
            <p class="text-sm text-gray-500 text-center py-4">Data guru tidak ditemukan</p>
        @endif
    </div>

    <!-- Quick Links -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-link text-primary-600 mr-2"></i>
            Quick Links
        </h3>
        <div class="space-y-2">
            <a href="{{ route('absensi-guru.index') }}" 
               class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition group">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-600 transition">
                        <i class="fas fa-clipboard-check text-blue-600 text-sm group-hover:text-white"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-700">Riwayat Absensi</span>
                </div>
                <i class="fas fa-arrow-right text-gray-400 group-hover:text-primary-600"></i>
            </a>
            <a href="{{ route('password.change') }}" 
               class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition group">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-600 transition">
                        <i class="fas fa-key text-green-600 text-sm group-hover:text-white"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-700">Ubah Password</span>
                </div>
                <i class="fas fa-arrow-right text-gray-400 group-hover:text-primary-600"></i>
            </a>
            <a href="{{ route('profile.edit') }}" 
               class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition group">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-600 transition">
                        <i class="fas fa-user-edit text-purple-600 text-sm group-hover:text-white"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-700">Edit Profil</span>
                </div>
                <i class="fas fa-arrow-right text-gray-400 group-hover:text-primary-600"></i>
            </a>
        </div>
    </div>
</div>
@endsection
