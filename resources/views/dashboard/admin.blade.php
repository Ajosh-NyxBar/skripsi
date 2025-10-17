@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Administrator')
@section('page-subtitle', 'Selamat datang di panel admin')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <!-- Total Guru -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Guru</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalGuru }}</p>
                <p class="text-xs text-gray-500 mt-1">Guru Aktif</p>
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
                <p class="text-xs text-gray-500 mt-1">Siswa Aktif</p>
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
                <p class="text-xs text-gray-500 mt-1">Kelas Aktif</p>
            </div>
            <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                <i class="fas fa-door-open text-white text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Users -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total User</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalUsers }}</p>
                <p class="text-xs text-gray-500 mt-1">User Terdaftar</p>
            </div>
            <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg">
                <i class="fas fa-users text-white text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts & Recent Activity -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Absensi Chart -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-chart-bar text-primary-600 mr-2"></i>
                Absensi Hari Ini
            </h3>
            <span class="text-sm text-gray-500">{{ now()->format('d/m/Y') }}</span>
        </div>
        <div class="space-y-4">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-700">Hadir</span>
                    <span class="text-sm font-semibold text-green-600">{{ $absensiHadir }} guru</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div class="bg-gradient-to-r from-green-500 to-green-600 h-3 rounded-full" 
                         style="width: {{ $totalGuru > 0 ? ($absensiHadir / $totalGuru * 100) : 0 }}%"></div>
                </div>
            </div>
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-700">Belum Absen</span>
                    <span class="text-sm font-semibold text-gray-600">{{ $totalGuru - $absensiHadir }} guru</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div class="bg-gradient-to-r from-gray-400 to-gray-500 h-3 rounded-full" 
                         style="width: {{ $totalGuru > 0 ? (($totalGuru - $absensiHadir) / $totalGuru * 100) : 0 }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-history text-primary-600 mr-2"></i>
            Aktivitas Terbaru
        </h3>
        <div class="space-y-4">
            @forelse($recentActivities as $activity)
                <div class="flex items-start space-x-3 pb-3 border-b border-gray-100 last:border-0">
                    <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-info-circle text-primary-600"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-800">{{ $activity->description }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $activity->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500 text-center py-4">Belum ada aktivitas</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">
        <i class="fas fa-bolt text-primary-600 mr-2"></i>
        Quick Actions
    </h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('guru.create') }}" 
           class="flex flex-col items-center p-4 border-2 border-gray-200 rounded-xl hover:border-primary-500 hover:bg-primary-50 transition group">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-3 group-hover:bg-blue-600 transition">
                <i class="fas fa-user-plus text-blue-600 text-xl group-hover:text-white"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 text-center">Tambah Guru</span>
        </a>
        <a href="{{ route('siswa.create') }}" 
           class="flex flex-col items-center p-4 border-2 border-gray-200 rounded-xl hover:border-primary-500 hover:bg-primary-50 transition group">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-3 group-hover:bg-green-600 transition">
                <i class="fas fa-user-graduate text-green-600 text-xl group-hover:text-white"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 text-center">Tambah Siswa</span>
        </a>
        <a href="{{ route('qrcode.create') }}" 
           class="flex flex-col items-center p-4 border-2 border-gray-200 rounded-xl hover:border-primary-500 hover:bg-primary-50 transition group">
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-3 group-hover:bg-purple-600 transition">
                <i class="fas fa-qrcode text-purple-600 text-xl group-hover:text-white"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 text-center">Generate QR</span>
        </a>
        <a href="{{ route('saw.calculate') }}" 
           class="flex flex-col items-center p-4 border-2 border-gray-200 rounded-xl hover:border-primary-500 hover:bg-primary-50 transition group">
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mb-3 group-hover:bg-orange-600 transition">
                <i class="fas fa-calculator text-orange-600 text-xl group-hover:text-white"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 text-center">Hitung SAW</span>
        </a>
    </div>
</div>
@endsection
