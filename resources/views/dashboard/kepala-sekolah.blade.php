@extends('layouts.app')

@section('title', 'Dashboard Kepala Sekolah')
@section('page-title', 'Dashboard Kepala Sekolah')
@section('page-subtitle', 'Overview sistem dan laporan sekolah')

@section('content')
<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <!-- Total Guru -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-white bg-opacity-30 rounded-xl flex items-center justify-center">
                <i class="fas fa-chalkboard-teacher text-2xl"></i>
            </div>
            <i class="fas fa-arrow-up text-xl opacity-50"></i>
        </div>
        <p class="text-3xl font-bold mb-1">{{ $totalGuru }}</p>
        <p class="text-blue-100 text-sm">Total Guru</p>
    </div>

    <!-- Total Siswa -->
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-white bg-opacity-30 rounded-xl flex items-center justify-center">
                <i class="fas fa-user-graduate text-2xl"></i>
            </div>
            <i class="fas fa-arrow-up text-xl opacity-50"></i>
        </div>
        <p class="text-3xl font-bold mb-1">{{ $totalSiswa }}</p>
        <p class="text-green-100 text-sm">Total Siswa</p>
    </div>

    <!-- Rata-rata Kehadiran -->
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-white bg-opacity-30 rounded-xl flex items-center justify-center">
                <i class="fas fa-percentage text-2xl"></i>
            </div>
            <i class="fas fa-check text-xl opacity-50"></i>
        </div>
        <p class="text-3xl font-bold mb-1">{{ number_format($rataRataKehadiran, 1) }}%</p>
        <p class="text-purple-100 text-sm">Kehadiran Guru</p>
    </div>

    <!-- Total Kelas -->
    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-white bg-opacity-30 rounded-xl flex items-center justify-center">
                <i class="fas fa-door-open text-2xl"></i>
            </div>
            <i class="fas fa-layer-group text-xl opacity-50"></i>
        </div>
        <p class="text-3xl font-bold mb-1">{{ $totalKelas }}</p>
        <p class="text-orange-100 text-sm">Total Kelas</p>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Ranking Siswa Terbaik -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-trophy text-yellow-500 mr-2"></i>
                Top 5 Siswa Terbaik
            </h3>
            <a href="{{ route('saw.ranking') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="space-y-4">
            @forelse($topSiswa as $index => $siswa)
                <div class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                    <div class="flex-shrink-0">
                        @if($index == 0)
                            <div class="w-10 h-10 bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-full flex items-center justify-center text-white font-bold shadow-lg">
                                1
                            </div>
                        @elseif($index == 1)
                            <div class="w-10 h-10 bg-gradient-to-br from-gray-300 to-gray-400 rounded-full flex items-center justify-center text-white font-bold shadow-lg">
                                2
                            </div>
                        @elseif($index == 2)
                            <div class="w-10 h-10 bg-gradient-to-br from-orange-400 to-orange-500 rounded-full flex items-center justify-center text-white font-bold shadow-lg">
                                3
                            </div>
                        @else
                            <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 font-bold">
                                {{ $index + 1 }}
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-800 truncate">{{ $siswa->nama_siswa }}</p>
                        <p class="text-xs text-gray-500">{{ $siswa->kelas->nama_kelas ?? '-' }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-bold text-primary-600">{{ number_format($siswa->nilai_akhir, 2) }}</p>
                        <p class="text-xs text-gray-500">Score</p>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500 py-8">Belum ada data ranking</p>
            @endforelse
        </div>
    </div>

    <!-- Absensi Minggu Ini -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-6">
            <i class="fas fa-calendar-week text-primary-600 mr-2"></i>
            Absensi Minggu Ini
        </h3>
        <div class="space-y-3">
            @foreach($absensiMingguIni as $day => $data)
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-gray-700">{{ $day }}</span>
                        <span class="text-sm font-semibold text-gray-800">
                            {{ $data['hadir'] }}/{{ $totalGuru }}
                        </span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div class="bg-gradient-to-r from-primary-500 to-primary-600 h-2.5 rounded-full transition-all duration-500" 
                             style="width: {{ $totalGuru > 0 ? ($data['hadir'] / $totalGuru * 100) : 0 }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Kriteria & Action Buttons -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Kriteria Penilaian -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-sliders-h text-primary-600 mr-2"></i>
                Kriteria Penilaian
            </h3>
            <a href="{{ route('kriteria.index') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                Kelola <i class="fas fa-cog ml-1"></i>
            </a>
        </div>
        <div class="space-y-3">
            @forelse($kriteriaList as $kriteria)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800">{{ $kriteria->nama_kriteria }}</p>
                        <p class="text-xs text-gray-500">{{ $kriteria->tipe }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-bold text-primary-600">{{ $kriteria->bobot }}%</p>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500 py-4">Belum ada kriteria</p>
            @endforelse
        </div>
    </div>

    <!-- Quick Reports -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-6">
            <i class="fas fa-file-alt text-primary-600 mr-2"></i>
            Laporan Cepat
        </h3>
        <div class="space-y-3">
            <a href="{{ route('absensi-guru.index') }}" 
               class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition group">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-600 transition">
                        <i class="fas fa-clipboard-check text-blue-600 group-hover:text-white"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-700">Laporan Absensi</span>
                </div>
                <i class="fas fa-arrow-right text-gray-400 group-hover:text-primary-600"></i>
            </a>
            <a href="{{ route('saw.ranking') }}" 
               class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition group">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-600 transition">
                        <i class="fas fa-trophy text-green-600 group-hover:text-white"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-700">Ranking Siswa</span>
                </div>
                <i class="fas fa-arrow-right text-gray-400 group-hover:text-primary-600"></i>
            </a>
            <a href="{{ route('penilaian.index') }}" 
               class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition group">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-600 transition">
                        <i class="fas fa-star text-purple-600 group-hover:text-white"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-700">Laporan Penilaian</span>
                </div>
                <i class="fas fa-arrow-right text-gray-400 group-hover:text-primary-600"></i>
            </a>
        </div>
    </div>
</div>
@endsection
