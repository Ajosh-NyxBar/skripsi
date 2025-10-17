@extends('layouts.app')

@section('title', 'Detail Siswa - ' . $siswa->nama)

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('siswa.index') }}" 
               class="text-gray-600 hover:text-gray-800 transition">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Detail Siswa</h1>
                <p class="text-gray-600 mt-1">Informasi lengkap siswa</p>
            </div>
        </div>
        
        <div class="flex items-center gap-3">
            @can('update', $siswa)
            <a href="{{ route('siswa.edit', $siswa) }}" 
               class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-medium rounded-lg transition shadow-md">
                <i class="fas fa-edit mr-2"></i>
                Edit Data
            </a>
            @endcan
            
            @can('delete', $siswa)
            <form action="{{ route('siswa.destroy', $siswa) }}" 
                  method="POST" 
                  class="inline-block"
                  onsubmit="return confirm('Yakin ingin menghapus siswa {{ $siswa->nama }}? Data akan dipindahkan ke trash.')">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white font-medium rounded-lg transition shadow-md">
                    <i class="fas fa-trash mr-2"></i>
                    Hapus
                </button>
            </form>
            @endcan
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm">
        <div class="flex items-center">
            <i class="fas fa-check-circle text-green-500 mr-3"></i>
            <p class="text-green-700 font-medium">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Profile Card -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6">
                <!-- Photo -->
                <div class="text-center mb-6">
                    @if($siswa->foto)
                    <img src="{{ asset('storage/' . $siswa->foto) }}" 
                         alt="{{ $siswa->nama }}"
                         class="w-48 h-48 rounded-full object-cover mx-auto border-4 border-primary-200 shadow-lg">
                    @else
                    <div class="w-48 h-48 rounded-full bg-gradient-to-br from-primary-100 to-primary-200 flex items-center justify-center mx-auto border-4 border-primary-200 shadow-lg">
                        <i class="fas fa-user text-6xl text-primary-400"></i>
                    </div>
                    @endif
                    
                    <h2 class="text-2xl font-bold text-gray-800 mt-4">{{ $siswa->nama }}</h2>
                    <p class="text-gray-600">{{ $siswa->nis }}</p>
                    
                    <!-- Status Badge -->
                    <div class="mt-3">
                        @if($siswa->status == 'aktif')
                        <span class="px-4 py-2 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>Siswa Aktif
                        </span>
                        @else
                        <span class="px-4 py-2 text-sm font-semibold rounded-full bg-gray-100 text-gray-800">
                            <i class="fas fa-times-circle mr-1"></i>Tidak Aktif
                        </span>
                        @endif
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="border-t pt-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Kelas</span>
                        <span class="font-semibold text-primary-600">{{ $siswa->kelas->nama_kelas }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Jenis Kelamin</span>
                        <span class="font-semibold">
                            @if($siswa->jenis_kelamin == 'L')
                            <span class="text-blue-600"><i class="fas fa-mars mr-1"></i>Laki-laki</span>
                            @else
                            <span class="text-pink-600"><i class="fas fa-venus mr-1"></i>Perempuan</span>
                            @endif
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Umur</span>
                        <span class="font-semibold">{{ $siswa->tanggal_lahir->age }} tahun</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Personal Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center border-b pb-3">
                    <i class="fas fa-id-card text-primary-600 mr-2"></i>
                    Informasi Pribadi
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-medium text-gray-500">NIS</label>
                        <p class="text-gray-900 font-medium">{{ $siswa->nis }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">NISN</label>
                        <p class="text-gray-900 font-medium">{{ $siswa->nisn }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Nama Lengkap</label>
                        <p class="text-gray-900 font-medium">{{ $siswa->nama }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Tempat, Tanggal Lahir</label>
                        <p class="text-gray-900 font-medium">{{ $siswa->tempat_lahir }}, {{ $siswa->tanggal_lahir->format('d F Y') }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Agama</label>
                        <p class="text-gray-900 font-medium">{{ $siswa->agama }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Jenis Kelamin</label>
                        <p class="text-gray-900 font-medium">{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium text-gray-500">Alamat</label>
                        <p class="text-gray-900 font-medium">{{ $siswa->alamat }}</p>
                    </div>
                    @if($siswa->no_telepon)
                    <div>
                        <label class="text-sm font-medium text-gray-500">No. Telepon</label>
                        <p class="text-gray-900 font-medium">
                            <i class="fas fa-phone text-primary-600 mr-2"></i>{{ $siswa->no_telepon }}
                        </p>
                    </div>
                    @endif
                    @if($siswa->email)
                    <div>
                        <label class="text-sm font-medium text-gray-500">Email</label>
                        <p class="text-gray-900 font-medium">
                            <i class="fas fa-envelope text-primary-600 mr-2"></i>{{ $siswa->email }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Parent Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center border-b pb-3">
                    <i class="fas fa-users text-primary-600 mr-2"></i>
                    Informasi Orang Tua / Wali
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($siswa->nama_ayah)
                    <div>
                        <label class="text-sm font-medium text-gray-500">Nama Ayah</label>
                        <p class="text-gray-900 font-medium">{{ $siswa->nama_ayah }}</p>
                    </div>
                    @endif
                    @if($siswa->nama_ibu)
                    <div>
                        <label class="text-sm font-medium text-gray-500">Nama Ibu</label>
                        <p class="text-gray-900 font-medium">{{ $siswa->nama_ibu }}</p>
                    </div>
                    @endif
                    @if($siswa->pekerjaan_ayah)
                    <div>
                        <label class="text-sm font-medium text-gray-500">Pekerjaan Ayah</label>
                        <p class="text-gray-900 font-medium">{{ $siswa->pekerjaan_ayah }}</p>
                    </div>
                    @endif
                    @if($siswa->pekerjaan_ibu)
                    <div>
                        <label class="text-sm font-medium text-gray-500">Pekerjaan Ibu</label>
                        <p class="text-gray-900 font-medium">{{ $siswa->pekerjaan_ibu }}</p>
                    </div>
                    @endif
                    @if($siswa->no_telepon_ortu)
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium text-gray-500">No. Telepon Orang Tua</label>
                        <p class="text-gray-900 font-medium">
                            <i class="fas fa-phone text-primary-600 mr-2"></i>{{ $siswa->no_telepon_ortu }}
                        </p>
                    </div>
                    @endif
                    
                    @if(!$siswa->nama_ayah && !$siswa->nama_ibu && !$siswa->no_telepon_ortu)
                    <div class="md:col-span-2 text-center py-4">
                        <i class="fas fa-info-circle text-gray-300 text-3xl mb-2"></i>
                        <p class="text-gray-500">Data orang tua belum dilengkapi</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Academic Performance -->
            @if(isset($prestasi) && $prestasi->count() > 0)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center border-b pb-3">
                    <i class="fas fa-trophy text-primary-600 mr-2"></i>
                    Prestasi Terbaru
                </h3>
                
                <div class="space-y-4">
                    @foreach($prestasi->take(5) as $p)
                    <div class="flex items-start gap-4 p-4 bg-gradient-to-r from-yellow-50 to-orange-50 rounded-lg border-l-4 border-yellow-400">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center">
                                <i class="fas fa-medal text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-800">{{ $p->nama_prestasi }}</h4>
                            <p class="text-sm text-gray-600 mt-1">{{ $p->tingkat }} - {{ $p->tahun }}</p>
                            @if($p->keterangan)
                            <p class="text-xs text-gray-500 mt-1">{{ $p->keterangan }}</p>
                            @endif
                        </div>
                        <div class="flex-shrink-0">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-200 text-yellow-800">
                                {{ $p->peringkat }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Assessment History -->
            @if(isset($riwayat_penilaian) && $riwayat_penilaian->count() > 0)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center border-b pb-3">
                    <i class="fas fa-chart-line text-primary-600 mr-2"></i>
                    Riwayat Penilaian
                </h3>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tahun Ajaran</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Semester</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kriteria</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Nilai</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($riwayat_penilaian->take(10) as $nilai)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $nilai->tahun_ajaran }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">Semester {{ $nilai->semester }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $nilai->kriteria->nama_kriteria }}</td>
                                <td class="px-4 py-3 text-sm text-center">
                                    <span class="px-3 py-1 rounded-full font-semibold
                                        {{ $nilai->nilai >= 80 ? 'bg-green-100 text-green-800' : 
                                           ($nilai->nilai >= 70 ? 'bg-blue-100 text-blue-800' : 
                                           ($nilai->nilai >= 60 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                                        {{ number_format($nilai->nilai, 1) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                @if($riwayat_penilaian->count() > 10)
                <div class="mt-4 text-center">
                    <a href="{{ route('penilaian.index', ['siswa_id' => $siswa->id]) }}" 
                       class="text-primary-600 hover:text-primary-700 font-medium">
                        Lihat semua penilaian <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                @endif
            </div>
            @endif

            <!-- Metadata -->
            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500">Dibuat pada:</span>
                        <p class="text-gray-700 font-medium">{{ $siswa->created_at->format('d F Y, H:i') }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500">Terakhir diubah:</span>
                        <p class="text-gray-700 font-medium">{{ $siswa->updated_at->format('d F Y, H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
