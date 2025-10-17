@extends('layouts.app')

@section('title', 'Penilaian Siswa')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Penilaian Siswa</h1>
            <p class="text-gray-600 mt-1">Kelola penilaian siswa berdasarkan kriteria</p>
        </div>
        @can('create', App\Models\PenilaianSiswa::class)
        <div class="flex gap-3">
            <a href="{{ route('penilaian.create-single') }}" 
               class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition shadow-md">
                <i class="fas fa-user-edit mr-2"></i>
                Input Nilai Per Siswa
            </a>
            <a href="{{ route('penilaian.create-batch') }}" 
               class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition shadow-md">
                <i class="fas fa-users-cog mr-2"></i>
                Input Nilai Per Kelas
            </a>
        </div>
        @endcan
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

    @if(session('error'))
    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-sm">
        <div class="flex items-center">
            <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
            <p class="text-red-700 font-medium">{{ session('error') }}</p>
        </div>
    </div>
    @endif

    <!-- Filter Card -->
    <div class="bg-white rounded-lg shadow-md mb-6 p-6">
        <form method="GET" action="{{ route('penilaian.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <!-- Kelas Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-school mr-1"></i> Kelas
                    </label>
                    <select name="kelas_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Semua Kelas</option>
                        @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Siswa Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user-graduate mr-1"></i> Siswa
                    </label>
                    <select name="siswa_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Semua Siswa</option>
                        @foreach($siswa as $s)
                        <option value="{{ $s->id }}" {{ request('siswa_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->nama }} ({{ $s->nis }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Kriteria Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-star mr-1"></i> Kriteria
                    </label>
                    <select name="kriteria_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Semua Kriteria</option>
                        @foreach($kriteria as $kr)
                        <option value="{{ $kr->id }}" {{ request('kriteria_id') == $kr->id ? 'selected' : '' }}>
                            {{ $kr->nama_kriteria }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tahun Ajaran Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-calendar mr-1"></i> Tahun Ajaran
                    </label>
                    <input type="text" 
                           name="tahun_ajaran" 
                           value="{{ request('tahun_ajaran') }}"
                           placeholder="2024/2025"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>

                <!-- Semester Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-book mr-1"></i> Semester
                    </label>
                    <select name="semester" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Semua</option>
                        <option value="1" {{ request('semester') == '1' ? 'selected' : '' }}>Semester 1</option>
                        <option value="2" {{ request('semester') == '2' ? 'selected' : '' }}>Semester 2</option>
                    </select>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-3">
                <button type="submit" 
                        class="px-6 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition shadow-sm">
                    <i class="fas fa-filter mr-2"></i>
                    Filter
                </button>
                <a href="{{ route('penilaian.index') }}" 
                   class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition">
                    <i class="fas fa-redo mr-2"></i>
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- Stats Summary -->
        <div class="bg-gradient-to-r from-primary-50 to-primary-100 p-4 border-b border-primary-200">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="text-center">
                    <p class="text-2xl font-bold text-primary-700">{{ $penilaian->total() }}</p>
                    <p class="text-sm text-gray-600">Total Penilaian</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-blue-700">{{ $stats['siswa_dinilai'] ?? 0 }}</p>
                    <p class="text-sm text-gray-600">Siswa Dinilai</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-green-700">{{ $stats['rata_rata'] ?? 0 }}</p>
                    <p class="text-sm text-gray-600">Rata-rata Nilai</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-purple-700">{{ $stats['periode_aktif'] ?? '-' }}</p>
                    <p class="text-sm text-gray-600">Periode Aktif</p>
                </div>
            </div>
        </div>

        <!-- Table -->
        @if($penilaian->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Siswa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kriteria</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($penilaian as $p)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ ($penilaian->currentPage() - 1) * $penilaian->perPage() + $loop->iteration }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                @if($p->siswa->foto)
                                <img src="{{ asset('storage/' . $p->siswa->foto) }}" 
                                     alt="{{ $p->siswa->nama }}"
                                     class="w-8 h-8 rounded-full object-cover mr-3">
                                @else
                                <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-gray-400 text-xs"></i>
                                </div>
                                @endif
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $p->siswa->nama }}</div>
                                    <div class="text-xs text-gray-500">{{ $p->siswa->nis }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-primary-100 text-primary-800">
                                {{ $p->siswa->kelas->nama_kelas }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $p->kriteria->nama_kriteria }}</div>
                            <div class="text-xs text-gray-500">Bobot: {{ $p->kriteria->bobot }}%</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="px-3 py-1 text-sm font-semibold rounded-full
                                {{ $p->nilai >= 80 ? 'bg-green-100 text-green-800' : 
                                   ($p->nilai >= 70 ? 'bg-blue-100 text-blue-800' : 
                                   ($p->nilai >= 60 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                                {{ number_format($p->nilai, 1) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $p->tahun_ajaran }}</div>
                            <div class="text-xs text-gray-500">Semester {{ $p->semester }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                            <div class="flex items-center justify-center gap-2">
                                @can('update', $p)
                                <button type="button" 
                                        onclick="editNilai({{ $p->id }}, {{ $p->nilai }})"
                                        class="text-yellow-600 hover:text-yellow-800 transition"
                                        title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                @endcan
                                
                                @can('delete', $p)
                                <form action="{{ route('penilaian.destroy', $p) }}" 
                                      method="POST" 
                                      class="inline-block"
                                      onsubmit="return confirm('Yakin ingin menghapus nilai ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-800 transition"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $penilaian->links() }}
        </div>
        @else
        <!-- Empty State -->
        <div class="text-center py-12">
            <i class="fas fa-chart-bar text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada data penilaian</h3>
            <p class="text-gray-500 mb-4">
                @if(request()->hasAny(['kelas_id', 'siswa_id', 'kriteria_id', 'tahun_ajaran', 'semester']))
                Coba ubah filter pencarian Anda
                @else
                Mulai dengan menginput nilai siswa
                @endif
            </p>
            @can('create', App\Models\PenilaianSiswa::class)
            <div class="flex gap-3 justify-center">
                <a href="{{ route('penilaian.create-single') }}" 
                   class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition">
                    <i class="fas fa-plus mr-2"></i>
                    Input Nilai Per Siswa
                </a>
                <a href="{{ route('penilaian.create-batch') }}" 
                   class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition">
                    <i class="fas fa-plus mr-2"></i>
                    Input Nilai Per Kelas
                </a>
            </div>
            @endcan
        </div>
        @endif
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Edit Nilai</h3>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="edit_nilai" class="block text-sm font-medium text-gray-700 mb-2">Nilai Baru</label>
                    <input type="number" 
                           id="edit_nilai" 
                           name="nilai" 
                           min="0" 
                           max="100" 
                           step="0.01"
                           required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div class="flex gap-3 justify-end">
                    <button type="button" 
                            onclick="closeEditModal()"
                            class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function editNilai(id, currentNilai) {
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editForm');
        const input = document.getElementById('edit_nilai');
        
        form.action = `/penilaian/${id}`;
        input.value = currentNilai;
        modal.classList.remove('hidden');
    }
    
    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
    
    // Close modal on outside click
    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditModal();
        }
    });
</script>
@endpush
@endsection
