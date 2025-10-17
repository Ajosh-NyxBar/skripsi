@extends('layouts.app')

@section('title', 'Dashboard Tata Usaha')
@section('page-title', 'Dashboard Tata Usaha')
@section('page-subtitle', 'Panel administrasi sekolah')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <!-- Total Guru -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Guru</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalGuru }}</p>
                <p class="text-xs text-gray-500 mt-1">
                    <i class="fas fa-arrow-up text-green-500 mr-1"></i>
                    Guru Aktif
                </p>
            </div>
            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                <i class="fas fa-chalkboard-teacher text-white text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Siswa -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Siswa</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalSiswa }}</p>
                <p class="text-xs text-gray-500 mt-1">
                    <i class="fas fa-arrow-up text-green-500 mr-1"></i>
                    Siswa Aktif
                </p>
            </div>
            <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg">
                <i class="fas fa-user-graduate text-white text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Kelas -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Kelas</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalKelas }}</p>
                <p class="text-xs text-gray-500 mt-1">
                    <i class="fas fa-check text-green-500 mr-1"></i>
                    Kelas Aktif
                </p>
            </div>
            <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                <i class="fas fa-door-open text-white text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- QR Code Aktif -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">QR Code Aktif</p>
                <p class="text-3xl font-bold text-gray-800">{{ $qrCodeAktif }}</p>
                <p class="text-xs text-gray-500 mt-1">
                    <i class="fas fa-info-circle text-blue-500 mr-1"></i>
                    Hari Ini
                </p>
            </div>
            <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg">
                <i class="fas fa-qrcode text-white text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Absensi Hari Ini -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-clipboard-check text-primary-600 mr-2"></i>
                Absensi Hari Ini
            </h3>
            <span class="text-sm text-gray-500">{{ now()->format('d/m/Y') }}</span>
        </div>
        <div class="space-y-4 mb-6">
            <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-user-check text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Guru Hadir</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $absensiHariIni['hadir'] }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-600">dari</p>
                    <p class="text-2xl font-bold text-gray-400">{{ $totalGuru }}</p>
                </div>
            </div>
            <div class="flex items-center justify-between p-4 bg-orange-50 rounded-lg">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-user-clock text-orange-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Belum Absen</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $absensiHariIni['belum'] }}</p>
                    </div>
                </div>
                <span class="text-sm font-medium text-orange-600">
                    {{ number_format(($absensiHariIni['belum'] / $totalGuru) * 100, 1) }}%
                </span>
            </div>
        </div>
        <a href="{{ route('absensi-guru.index') }}" 
           class="block w-full text-center px-4 py-2 border-2 border-primary-600 text-primary-600 rounded-lg hover:bg-primary-50 transition font-medium">
            <i class="fas fa-eye mr-2"></i>Lihat Detail Absensi
        </a>
    </div>

    <!-- QR Code Management -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-qrcode text-primary-600 mr-2"></i>
                Manajemen QR Code
            </h3>
        </div>
        
        @if($qrCodeToday)
            <div class="text-center mb-6">
                <div class="inline-block p-4 bg-gray-50 rounded-xl mb-4">
                    {!! $qrCodeToday->qr_code_image !!}
                </div>
                <p class="text-sm text-gray-600 mb-2">QR Code Hari Ini</p>
                <div class="flex items-center justify-center space-x-4 text-sm">
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full font-medium">
                        <i class="fas fa-check-circle mr-1"></i>Aktif
                    </span>
                    <span class="text-gray-500">
                        <i class="fas fa-clock mr-1"></i>
                        {{ $qrCodeToday->berlaku_mulai }} - {{ $qrCodeToday->berlaku_sampai }}
                    </span>
                </div>
            </div>
        @else
            <div class="text-center py-8 mb-6">
                <div class="w-20 h-20 bg-gray-100 rounded-xl mx-auto mb-4 flex items-center justify-center">
                    <i class="fas fa-qrcode text-gray-400 text-4xl"></i>
                </div>
                <p class="text-gray-600 mb-4">Belum ada QR Code aktif untuk hari ini</p>
            </div>
        @endif

        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('qrcode.create') }}" 
               class="flex flex-col items-center p-4 border-2 border-gray-200 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition group">
                <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center mb-2 group-hover:bg-primary-600 transition">
                    <i class="fas fa-plus text-primary-600 group-hover:text-white"></i>
                </div>
                <span class="text-sm font-medium text-gray-700">Buat QR</span>
            </a>
            <a href="{{ route('qrcode.index') }}" 
               class="flex flex-col items-center p-4 border-2 border-gray-200 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition group">
                <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center mb-2 group-hover:bg-primary-600 transition">
                    <i class="fas fa-list text-primary-600 group-hover:text-white"></i>
                </div>
                <span class="text-sm font-medium text-gray-700">Kelola QR</span>
            </a>
        </div>
    </div>
</div>

<!-- Data Management -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-6">
        <i class="fas fa-database text-primary-600 mr-2"></i>
        Manajemen Data
    </h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('guru.index') }}" 
           class="flex flex-col items-center p-6 border-2 border-gray-200 rounded-xl hover:border-primary-500 hover:bg-primary-50 transition group">
            <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-3 group-hover:bg-blue-600 transition">
                <i class="fas fa-chalkboard-teacher text-blue-600 text-2xl group-hover:text-white"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 text-center">Data Guru</span>
            <span class="text-xs text-gray-500 mt-1">{{ $totalGuru }} guru</span>
        </a>
        <a href="{{ route('siswa.index') }}" 
           class="flex flex-col items-center p-6 border-2 border-gray-200 rounded-xl hover:border-primary-500 hover:bg-primary-50 transition group">
            <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center mb-3 group-hover:bg-green-600 transition">
                <i class="fas fa-user-graduate text-green-600 text-2xl group-hover:text-white"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 text-center">Data Siswa</span>
            <span class="text-xs text-gray-500 mt-1">{{ $totalSiswa }} siswa</span>
        </a>
        <a href="{{ route('kelas.index') }}" 
           class="flex flex-col items-center p-6 border-2 border-gray-200 rounded-xl hover:border-primary-500 hover:bg-primary-50 transition group">
            <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center mb-3 group-hover:bg-purple-600 transition">
                <i class="fas fa-door-open text-purple-600 text-2xl group-hover:text-white"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 text-center">Data Kelas</span>
            <span class="text-xs text-gray-500 mt-1">{{ $totalKelas }} kelas</span>
        </a>
        <a href="{{ route('mata-pelajaran.index') }}" 
           class="flex flex-col items-center p-6 border-2 border-gray-200 rounded-xl hover:border-primary-500 hover:bg-primary-50 transition group">
            <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center mb-3 group-hover:bg-orange-600 transition">
                <i class="fas fa-book text-orange-600 text-2xl group-hover:text-white"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 text-center">Mata Pelajaran</span>
            <span class="text-xs text-gray-500 mt-1">{{ $totalMapel }} mapel</span>
        </a>
    </div>
</div>

<!-- Recent Activity -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-gray-800">
            <i class="fas fa-history text-primary-600 mr-2"></i>
            Aktivitas Terbaru
        </h3>
    </div>
    <div class="space-y-3">
        @forelse($recentActivities as $activity)
            <div class="flex items-start space-x-3 pb-3 border-b border-gray-100 last:border-0">
                <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-info-circle text-primary-600"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-gray-800">{{ $activity->description }}</p>
                    <div class="flex items-center mt-1 text-xs text-gray-500">
                        <i class="fas fa-user mr-1"></i>
                        {{ $activity->user->name ?? 'System' }}
                        <span class="mx-2">•</span>
                        <i class="fas fa-clock mr-1"></i>
                        {{ $activity->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-gray-500 py-4">Belum ada aktivitas</p>
        @endforelse
    </div>
</div>
@endsection
