@extends('layouts.app')

@section('title', 'Input Nilai Per Kelas')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center gap-3 mb-2">
            <a href="{{ route('penilaian.index') }}" 
               class="text-gray-600 hover:text-gray-800 transition">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Input Nilai Per Kelas</h1>
        </div>
        <p class="text-gray-600">Input nilai untuk semua siswa dalam satu kelas sekaligus</p>
    </div>

    <!-- Error Summary -->
    @if($errors->any())
    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-sm">
        <div class="flex items-start">
            <i class="fas fa-exclamation-circle text-red-500 mr-3 mt-1"></i>
            <div>
                <p class="text-red-700 font-medium mb-2">Terdapat {{ $errors->count() }} kesalahan:</p>
                <ul class="list-disc list-inside text-red-600 text-sm space-y-1">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <!-- Form Card -->
    <form action="{{ route('penilaian.store-batch') }}" method="POST" id="batchForm" class="space-y-6">
        @csrf

        <!-- Class & Criteria Selection -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-school text-primary-600 mr-2"></i>
                Pilih Kelas & Kriteria
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Kelas -->
                <div>
                    <label for="kelas_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Kelas <span class="text-red-500">*</span>
                    </label>
                    <select id="kelas_id"
                            name="kelas_id" 
                            required
                            onchange="loadSiswaList()"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Pilih Kelas</option>
                        @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                        @endforeach
                    </select>
                    @error('kelas_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kriteria -->
                <div>
                    <label for="kriteria_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Kriteria <span class="text-red-500">*</span>
                    </label>
                    <select id="kriteria_id"
                            name="kriteria_id" 
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Pilih Kriteria</option>
                        @foreach($kriteria as $kr)
                        <option value="{{ $kr->id }}" {{ old('kriteria_id') == $kr->id ? 'selected' : '' }}
                                data-bobot="{{ $kr->bobot }}"
                                data-tipe="{{ $kr->tipe }}">
                            {{ $kr->nama_kriteria }} (Bobot: {{ $kr->bobot }}%)
                        </option>
                        @endforeach
                    </select>
                    @error('kriteria_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tahun Ajaran -->
                <div>
                    <label for="tahun_ajaran" class="block text-sm font-medium text-gray-700 mb-2">
                        Tahun Ajaran <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="tahun_ajaran"
                           name="tahun_ajaran" 
                           value="{{ old('tahun_ajaran', date('Y') . '/' . (date('Y') + 1)) }}"
                           required
                           placeholder="2024/2025"
                           pattern="\d{4}/\d{4}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>

                <!-- Semester -->
                <div>
                    <label for="semester" class="block text-sm font-medium text-gray-700 mb-2">
                        Semester <span class="text-red-500">*</span>
                    </label>
                    <select id="semester"
                            name="semester" 
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Pilih</option>
                        <option value="1" {{ old('semester', (date('n') >= 7 && date('n') <= 12) ? '1' : '2') == '1' ? 'selected' : '' }}>
                            Semester 1
                        </option>
                        <option value="2" {{ old('semester', (date('n') >= 7 && date('n') <= 12) ? '1' : '2') == '2' ? 'selected' : '' }}>
                            Semester 2
                        </option>
                    </select>
                </div>
            </div>

            <!-- Kriteria Info -->
            <div id="kriteria-info" class="mt-4 p-4 bg-blue-50 rounded-lg border border-blue-200 hidden">
                <div class="flex items-start gap-3">
                    <i class="fas fa-info-circle text-blue-600 mt-1"></i>
                    <div>
                        <p class="font-medium text-blue-900">Informasi Kriteria:</p>
                        <p class="text-sm text-blue-700 mt-1">
                            <span id="kriteria-detail"></span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student List & Nilai Input -->
        <div id="siswa-container" class="hidden">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-users text-primary-600 mr-2"></i>
                        Daftar Siswa
                        <span id="siswa-count" class="ml-3 px-3 py-1 text-sm bg-primary-100 text-primary-800 rounded-full"></span>
                    </h2>
                    
                    <!-- Bulk Actions -->
                    <div class="flex items-center gap-3">
                        <input type="number" 
                               id="bulk-nilai" 
                               min="0" 
                               max="100" 
                               step="0.01"
                               placeholder="Nilai default"
                               class="w-32 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        <button type="button" 
                                onclick="applyBulkNilai()"
                                class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium rounded-lg transition">
                            <i class="fas fa-magic mr-1"></i>
                            Terapkan ke Semua
                        </button>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Foto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIS</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Siswa</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">JK</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Nilai</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody id="siswa-tbody" class="bg-white divide-y divide-gray-200">
                            <!-- Will be filled by JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('penilaian.index') }}" 
                   class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition shadow-md hover:shadow-lg">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Semua Penilaian
                </button>
            </div>
        </div>

        <!-- Empty State -->
        <div id="empty-state" class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-arrow-up text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Pilih Kelas dan Kriteria</h3>
            <p class="text-gray-500">Pilih kelas dan kriteria di atas untuk memulai input nilai</p>
        </div>
    </form>
</div>

@push('scripts')
<script>
    let siswaData = [];
    
    // Show kriteria info when selected
    document.getElementById('kriteria_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const infoDiv = document.getElementById('kriteria-info');
        const detailSpan = document.getElementById('kriteria-detail');
        
        if (this.value) {
            const bobot = selectedOption.dataset.bobot;
            const tipe = selectedOption.dataset.tipe;
            detailSpan.textContent = `Bobot: ${bobot}% | Tipe: ${tipe.toUpperCase()}`;
            infoDiv.classList.remove('hidden');
        } else {
            infoDiv.classList.add('hidden');
        }
    });
    
    // Load siswa list based on kelas
    function loadSiswaList() {
        const kelasId = document.getElementById('kelas_id').value;
        const container = document.getElementById('siswa-container');
        const emptyState = document.getElementById('empty-state');
        const tbody = document.getElementById('siswa-tbody');
        
        if (!kelasId) {
            container.classList.add('hidden');
            emptyState.classList.remove('hidden');
            return;
        }
        
        tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-4 text-center text-gray-500">Loading...</td></tr>';
        container.classList.remove('hidden');
        emptyState.classList.add('hidden');
        
        fetch(`/api/siswa/by-kelas/${kelasId}`)
            .then(response => response.json())
            .then(data => {
                siswaData = data;
                renderSiswaTable();
            })
            .catch(error => {
                console.error('Error:', error);
                tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-4 text-center text-red-500">Error loading siswa</td></tr>';
            });
    }
    
    function renderSiswaTable() {
        const tbody = document.getElementById('siswa-tbody');
        const countSpan = document.getElementById('siswa-count');
        
        if (siswaData.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada siswa di kelas ini</td></tr>';
            countSpan.textContent = '';
            return;
        }
        
        countSpan.textContent = `${siswaData.length} siswa`;
        
        tbody.innerHTML = siswaData.map((siswa, index) => `
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${index + 1}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    ${siswa.foto ? 
                        `<img src="/storage/${siswa.foto}" alt="${siswa.nama}" class="w-10 h-10 rounded-full object-cover">` :
                        `<div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>`
                    }
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${siswa.nis}</td>
                <td class="px-6 py-4">
                    <div class="text-sm font-medium text-gray-900">${siswa.nama}</div>
                    <input type="hidden" name="nilai[${siswa.id}][siswa_id]" value="${siswa.id}">
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    ${siswa.jenis_kelamin === 'L' ? 
                        '<span class="text-blue-600"><i class="fas fa-mars"></i></span>' :
                        '<span class="text-pink-600"><i class="fas fa-venus"></i></span>'
                    }
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <input type="number" 
                           name="nilai[${siswa.id}][nilai]" 
                           min="0" 
                           max="100" 
                           step="0.01"
                           required
                           placeholder="0-100"
                           onchange="updateNilaiStatus(this)"
                           class="w-24 px-3 py-2 text-center border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-center">
                    <span class="nilai-status px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                        Belum diisi
                    </span>
                </td>
            </tr>
        `).join('');
    }
    
    function updateNilaiStatus(input) {
        const row = input.closest('tr');
        const statusSpan = row.querySelector('.nilai-status');
        const value = parseFloat(input.value) || 0;
        
        if (!input.value) {
            statusSpan.className = 'nilai-status px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800';
            statusSpan.textContent = 'Belum diisi';
        } else if (value >= 80) {
            statusSpan.className = 'nilai-status px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800';
            statusSpan.textContent = 'Baik';
        } else if (value >= 70) {
            statusSpan.className = 'nilai-status px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800';
            statusSpan.textContent = 'Cukup';
        } else if (value >= 60) {
            statusSpan.className = 'nilai-status px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800';
            statusSpan.textContent = 'Kurang';
        } else {
            statusSpan.className = 'nilai-status px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800';
            statusSpan.textContent = 'Rendah';
        }
    }
    
    function applyBulkNilai() {
        const bulkValue = document.getElementById('bulk-nilai').value;
        
        if (!bulkValue) {
            alert('Masukkan nilai default terlebih dahulu');
            return;
        }
        
        const inputs = document.querySelectorAll('input[name^="nilai"][name$="[nilai]"]');
        inputs.forEach(input => {
            input.value = bulkValue;
            updateNilaiStatus(input);
        });
    }
    
    // Load siswa if kelas is already selected
    if (document.getElementById('kelas_id').value) {
        loadSiswaList();
    }
    
    // Form validation
    document.getElementById('batchForm').addEventListener('submit', function(e) {
        const inputs = document.querySelectorAll('input[name^="nilai"][name$="[nilai]"]');
        let hasEmptyValue = false;
        
        inputs.forEach(input => {
            if (!input.value || input.value === '') {
                hasEmptyValue = true;
            }
        });
        
        if (hasEmptyValue && !confirm('Beberapa siswa belum memiliki nilai. Lanjutkan?')) {
            e.preventDefault();
        }
    });
</script>
@endpush
@endsection
