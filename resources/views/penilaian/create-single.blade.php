@extends('layouts.app')

@section('title', 'Input Nilai Per Siswa')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center gap-3 mb-2">
            <a href="{{ route('penilaian.index') }}" 
               class="text-gray-600 hover:text-gray-800 transition">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Input Nilai Per Siswa</h1>
        </div>
        <p class="text-gray-600">Input nilai untuk semua kriteria sekaligus</p>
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
    <form action="{{ route('penilaian.store-single') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Student Selection -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-user-graduate text-primary-600 mr-2"></i>
                Pilih Siswa
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Kelas -->
                <div>
                    <label for="kelas_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Kelas <span class="text-red-500">*</span>
                    </label>
                    <select id="kelas_id"
                            name="kelas_id" 
                            required
                            onchange="loadSiswa()"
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

                <!-- Siswa -->
                <div>
                    <label for="siswa_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Siswa <span class="text-red-500">*</span>
                    </label>
                    <select id="siswa_id"
                            name="siswa_id" 
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Pilih Siswa</option>
                    </select>
                    @error('siswa_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Preview Card -->
                <div id="siswa-preview" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Preview</label>
                    <div class="flex items-center gap-3 p-3 bg-primary-50 rounded-lg border border-primary-200">
                        <img id="siswa-foto" src="" alt="" class="w-12 h-12 rounded-full object-cover">
                        <div>
                            <p id="siswa-nama" class="font-medium text-gray-900"></p>
                            <p id="siswa-nis" class="text-xs text-gray-600"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Period Selection -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-calendar text-primary-600 mr-2"></i>
                Periode Penilaian
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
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
                    <p class="mt-1 text-xs text-gray-500">Format: YYYY/YYYY (contoh: 2024/2025)</p>
                    @error('tahun_ajaran')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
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
                        <option value="">Pilih Semester</option>
                        <option value="1" {{ old('semester', (date('n') >= 7 && date('n') <= 12) ? '1' : '2') == '1' ? 'selected' : '' }}>
                            Semester 1 (Ganjil)
                        </option>
                        <option value="2" {{ old('semester', (date('n') >= 7 && date('n') <= 12) ? '1' : '2') == '2' ? 'selected' : '' }}>
                            Semester 2 (Genap)
                        </option>
                    </select>
                    @error('semester')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Nilai Input -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-star text-primary-600 mr-2"></i>
                Input Nilai per Kriteria
            </h2>
            
            <div class="space-y-4">
                @foreach($kriteria as $index => $kr)
                <div class="p-4 border border-gray-200 rounded-lg hover:border-primary-300 transition">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 rounded-full bg-primary-100 flex items-center justify-center">
                            <span class="text-primary-700 font-bold">{{ $index + 1 }}</span>
                        </div>
                        <div class="flex-1">
                            <label for="nilai_{{ $kr->id }}" class="block font-medium text-gray-900 mb-1">
                                {{ $kr->nama_kriteria }}
                            </label>
                            <p class="text-sm text-gray-600 mb-3">
                                Bobot: {{ $kr->bobot }}% | 
                                Tipe: {{ ucfirst($kr->tipe) }} |
                                Keterangan: {{ $kr->keterangan ?? '-' }}
                            </p>
                            <input type="hidden" name="nilai[{{ $kr->id }}][kriteria_id]" value="{{ $kr->id }}">
                            <div class="flex items-center gap-4">
                                <input type="number" 
                                       id="nilai_{{ $kr->id }}"
                                       name="nilai[{{ $kr->id }}][nilai]" 
                                       min="0" 
                                       max="100" 
                                       step="0.01"
                                       required
                                       value="{{ old('nilai.' . $kr->id . '.nilai') }}"
                                       placeholder="0 - 100"
                                       class="w-32 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                                <div class="flex-1">
                                    <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                                        <div id="progress_{{ $kr->id }}" class="h-full bg-primary-600 transition-all" style="width: 0%"></div>
                                    </div>
                                </div>
                                <span id="label_{{ $kr->id }}" class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                    0
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Update progress bars with JS -->
                <script>
                    (function() {
                        const input = document.getElementById('nilai_{{ $kr->id }}');
                        const progress = document.getElementById('progress_{{ $kr->id }}');
                        const label = document.getElementById('label_{{ $kr->id }}');
                        
                        input.addEventListener('input', function() {
                            const value = parseFloat(this.value) || 0;
                            const percentage = Math.min(100, Math.max(0, value));
                            progress.style.width = percentage + '%';
                            label.textContent = value.toFixed(1);
                            
                            // Color coding
                            label.className = 'px-3 py-1 text-xs font-semibold rounded-full ';
                            if (value >= 80) {
                                label.className += 'bg-green-100 text-green-800';
                                progress.className = 'h-full bg-green-600 transition-all';
                            } else if (value >= 70) {
                                label.className += 'bg-blue-100 text-blue-800';
                                progress.className = 'h-full bg-blue-600 transition-all';
                            } else if (value >= 60) {
                                label.className += 'bg-yellow-100 text-yellow-800';
                                progress.className = 'h-full bg-yellow-600 transition-all';
                            } else {
                                label.className += 'bg-red-100 text-red-800';
                                progress.className = 'h-full bg-red-600 transition-all';
                            }
                        });
                        
                        // Initialize if has old value
                        if (input.value) {
                            input.dispatchEvent(new Event('input'));
                        }
                    })();
                </script>
                @endforeach
            </div>

            @if($kriteria->count() === 0)
            <div class="text-center py-8">
                <i class="fas fa-exclamation-triangle text-yellow-500 text-4xl mb-3"></i>
                <p class="text-gray-600">Belum ada kriteria penilaian yang didefinisikan</p>
                <a href="{{ route('kriteria.create') }}" class="mt-3 inline-block text-primary-600 hover:text-primary-700 font-medium">
                    <i class="fas fa-plus mr-1"></i> Tambah Kriteria
                </a>
            </div>
            @endif
        </div>

        <!-- Action Buttons -->
        @if($kriteria->count() > 0)
        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('penilaian.index') }}" 
               class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition">
                <i class="fas fa-times mr-2"></i>
                Batal
            </a>
            <button type="submit" 
                    class="px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition shadow-md hover:shadow-lg">
                <i class="fas fa-save mr-2"></i>
                Simpan Penilaian
            </button>
        </div>
        @endif
    </form>
</div>

@push('scripts')
<script>
    // Load siswa based on kelas selection
    function loadSiswa() {
        const kelasId = document.getElementById('kelas_id').value;
        const siswaSelect = document.getElementById('siswa_id');
        const preview = document.getElementById('siswa-preview');
        
        siswaSelect.innerHTML = '<option value="">Loading...</option>';
        preview.classList.add('hidden');
        
        if (!kelasId) {
            siswaSelect.innerHTML = '<option value="">Pilih Siswa</option>';
            return;
        }
        
        fetch(`/api/siswa/by-kelas/${kelasId}`)
            .then(response => response.json())
            .then(data => {
                siswaSelect.innerHTML = '<option value="">Pilih Siswa</option>';
                data.forEach(siswa => {
                    const option = document.createElement('option');
                    option.value = siswa.id;
                    option.textContent = `${siswa.nama} (${siswa.nis})`;
                    option.dataset.foto = siswa.foto;
                    option.dataset.nama = siswa.nama;
                    option.dataset.nis = siswa.nis;
                    siswaSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error:', error);
                siswaSelect.innerHTML = '<option value="">Error loading siswa</option>';
            });
    }
    
    // Show siswa preview
    document.getElementById('siswa_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const preview = document.getElementById('siswa-preview');
        
        if (this.value) {
            const foto = selectedOption.dataset.foto;
            const nama = selectedOption.dataset.nama;
            const nis = selectedOption.dataset.nis;
            
            document.getElementById('siswa-foto').src = foto ? `/storage/${foto}` : '/images/default-avatar.png';
            document.getElementById('siswa-nama').textContent = nama;
            document.getElementById('siswa-nis').textContent = `NIS: ${nis}`;
            
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
    });
    
    // Load siswa if kelas is already selected (on page load with old values)
    if (document.getElementById('kelas_id').value) {
        loadSiswa();
    }
</script>
@endpush
@endsection
