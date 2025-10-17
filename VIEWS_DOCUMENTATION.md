# 📋 VIEWS DOCUMENTATION - SMPN 4 Absensi

**Created:** October 17, 2025  
**Status:** COMPLETE ✅

---

## 📁 Struktur Views yang Telah Dibuat

```
resources/views/
├── siswa/
│   ├── index.blade.php          ✅ Daftar siswa dengan search & filter
│   ├── create.blade.php         ✅ Form tambah siswa baru
│   ├── edit.blade.php           ✅ Form edit data siswa
│   └── show.blade.php           ✅ Detail lengkap siswa
│
└── penilaian/
    ├── index.blade.php          ✅ Daftar penilaian dengan filter
    ├── create-single.blade.php  ✅ Input nilai per siswa
    └── create-batch.blade.php   ✅ Input nilai per kelas
```

---

## 🎨 SISWA VIEWS

### 1. **siswa/index.blade.php** - Halaman Daftar Siswa

**Fitur Utama:**
- ✅ Search bar (NIS, NISN, nama siswa)
- ✅ Filter by: Kelas, Jenis Kelamin
- ✅ Stats summary (Total, Laki-laki, Perempuan, Aktif)
- ✅ Pagination dengan Laravel links
- ✅ Export Excel button
- ✅ Photo preview dalam tabel
- ✅ Status badge (Aktif/Tidak Aktif)
- ✅ Action buttons (View, Edit, Delete) dengan policy check
- ✅ Empty state ketika tidak ada data
- ✅ Success/Error alert messages

**UI Components:**
```blade
<!-- Stats Cards -->
4 cards: Total Siswa, Laki-laki, Perempuan, Aktif

<!-- Filter Form -->
- Search input (NIS/NISN/Nama)
- Kelas dropdown
- Jenis Kelamin dropdown
- Filter & Reset buttons

<!-- Table Columns -->
1. No (auto increment dari pagination)
2. Foto (circular avatar)
3. NIS/NISN
4. Nama & Tempat/Tanggal Lahir
5. Kelas (badge)
6. Jenis Kelamin (icon + text)
7. Status (badge)
8. Aksi (View/Edit/Delete icons)
```

**Route Dependencies:**
- `siswa.index` (GET)
- `siswa.create` (GET)
- `siswa.show` (GET)
- `siswa.edit` (GET)
- `siswa.destroy` (DELETE)
- `siswa.export` (GET)

---

### 2. **siswa/create.blade.php** - Form Tambah Siswa

**Fitur Utama:**
- ✅ Multi-section form (Data Identitas, Orang Tua, Sekolah)
- ✅ Required field indicators (red asterisk)
- ✅ Error validation summary di atas form
- ✅ Inline error messages per field
- ✅ Image upload dengan live preview
- ✅ Auto-focus pada error pertama
- ✅ Old value preservation on validation error
- ✅ Responsive grid layout (1 col mobile, 2 col desktop)

**Form Sections:**

**1. Data Identitas (10 fields)**
- NIS (required, max 20)
- NISN (required, max 20)
- Nama Lengkap (required, max 100)
- Jenis Kelamin (required, dropdown L/P)
- Tempat Lahir (required, max 50)
- Tanggal Lahir (required, date picker)
- Agama (required, dropdown 6 options)
- Alamat (required, textarea)
- No. Telepon (optional, max 15)
- Email (optional, max 50)

**2. Data Orang Tua (5 fields)**
- Nama Ayah (optional, max 100)
- Nama Ibu (optional, max 100)
- Pekerjaan Ayah (optional, max 50)
- Pekerjaan Ibu (optional, max 50)
- No. Telepon Ortu (optional, max 15)

**3. Data Sekolah (3 fields)**
- Kelas (required, dropdown dari DB)
- Status (required, dropdown Aktif/Tidak Aktif)
- Foto (optional, file upload JPG/PNG max 2MB)

**JavaScript Features:**
```javascript
// Image preview before upload
document.getElementById('foto').addEventListener('change', function(e) {
    // Preview image in #foto-preview
    // Show/hide preview container
});
```

---

### 3. **siswa/edit.blade.php** - Form Edit Siswa

**Fitur Utama:**
- ✅ Semua fitur sama dengan create.blade.php
- ✅ Pre-filled dengan data siswa existing
- ✅ Photo preview: current photo + new photo side by side
- ✅ Helper text: "Kosongkan jika tidak ingin mengubah foto"
- ✅ PUT method untuk update
- ✅ Back button ke index

**Differences from Create:**
- Action URL: `siswa.update`
- Method: PUT (via @method('PUT'))
- Values: Pre-filled dengan `old('field', $siswa->field)`
- Current photo preview ditampilkan

---

### 4. **siswa/show.blade.php** - Detail Siswa

**Fitur Utama:**
- ✅ 2-column layout (Profile Card + Details)
- ✅ Large circular photo (48x48 rounded)
- ✅ Status badge prominent
- ✅ Quick stats (Kelas, JK, Umur)
- ✅ 3 info cards: Pribadi, Orang Tua, Prestasi
- ✅ Riwayat penilaian table (10 terakhir)
- ✅ Edit & Delete buttons dengan policy
- ✅ Metadata (created_at, updated_at)
- ✅ Link ke penilaian.index dengan filter siswa_id

**Layout Structure:**

**Left Column (1/3):**
```blade
- Foto besar (circular, 48x48)
- Nama & NIS
- Status badge
- Quick Stats:
  * Kelas
  * Jenis Kelamin
  * Umur (auto calculated)
```

**Right Column (2/3):**
```blade
1. Informasi Pribadi Card
   - 2 column grid
   - All personal data

2. Informasi Orang Tua Card
   - Empty state if no data
   - 2 column grid

3. Prestasi Terbaru (if exists)
   - Top 5 prestasi
   - Medal icons
   - Yellow/Orange gradient cards

4. Riwayat Penilaian (if exists)
   - Table dengan color-coded scores
   - Link to view all

5. Metadata
   - Created & Updated timestamps
```

**Color Coding for Scores:**
- ≥80: Green (Baik)
- ≥70: Blue (Cukup)
- ≥60: Yellow (Kurang)
- <60: Red (Rendah)

---

## 📊 PENILAIAN VIEWS

### 5. **penilaian/index.blade.php** - Daftar Penilaian

**Fitur Utama:**
- ✅ 2 tombol input: Per Siswa & Per Kelas
- ✅ Advanced filter (5 options)
- ✅ Stats summary (Total, Siswa Dinilai, Rata-rata, Periode)
- ✅ Inline edit modal untuk update nilai cepat
- ✅ Photo preview dalam tabel
- ✅ Kriteria dengan bobot
- ✅ Color-coded nilai badges
- ✅ Delete dengan konfirmasi

**Filter Options:**
1. Kelas (dropdown)
2. Siswa (dropdown)
3. Kriteria (dropdown)
4. Tahun Ajaran (text input YYYY/YYYY)
5. Semester (dropdown 1/2)

**Table Columns:**
1. No
2. Siswa (foto + nama + NIS)
3. Kelas (badge)
4. Kriteria (nama + bobot)
5. Nilai (color-coded badge)
6. Periode (tahun ajaran + semester)
7. Aksi (Edit/Delete)

**Edit Modal:**
```javascript
// Quick edit nilai via modal
function editNilai(id, currentNilai) {
    // Show modal
    // Pre-fill nilai
    // Submit via PUT request
}
```

---

### 6. **penilaian/create-single.blade.php** - Input Nilai Per Siswa

**Fitur Utama:**
- ✅ 3-step workflow: Pilih Siswa → Periode → Input Nilai
- ✅ Cascading select (Kelas → Siswa via AJAX)
- ✅ Siswa preview card dengan foto
- ✅ Auto-detect semester & tahun ajaran
- ✅ Dynamic form untuk semua kriteria
- ✅ Progress bar per kriteria
- ✅ Real-time color coding
- ✅ Visual feedback saat input

**Workflow:**

**Step 1: Pilih Siswa**
```blade
- Dropdown Kelas (onchange load siswa)
- Dropdown Siswa (filled via AJAX)
- Preview Card:
  * Foto circular
  * Nama
  * NIS
```

**Step 2: Periode Penilaian**
```blade
- Tahun Ajaran (auto-filled)
- Semester (auto-detect 1/2)
```

**Step 3: Input Nilai**
```blade
For each kriteria:
  - Card dengan:
    * Nomor urut (circular badge)
    * Nama kriteria
    * Info: Bobot, Tipe, Keterangan
    * Input number (0-100, step 0.01)
    * Progress bar (visual indicator)
    * Label badge (color-coded)
```

**JavaScript Features:**
```javascript
// Load siswa by kelas
function loadSiswa() {
    fetch(`/api/siswa/by-kelas/${kelasId}`)
    // Populate dropdown
}

// Show siswa preview
document.getElementById('siswa_id').addEventListener('change', ...)

// Real-time progress bar & color coding
input.addEventListener('input', function() {
    // Update progress bar width
    // Update label color based on value
    // ≥80: Green, ≥70: Blue, ≥60: Yellow, <60: Red
});
```

**API Endpoint Required:**
- `GET /api/siswa/by-kelas/{kelas_id}` → Returns JSON array of siswa

---

### 7. **penilaian/create-batch.blade.php** - Input Nilai Per Kelas

**Fitur Utama:**
- ✅ Bulk input untuk 1 kelas, 1 kriteria
- ✅ Table-based input (semua siswa sekaligus)
- ✅ Bulk action: Set nilai default untuk semua
- ✅ Auto load siswa saat kelas dipilih
- ✅ Real-time status per siswa
- ✅ Photo preview dalam tabel
- ✅ Validation warning jika ada yang kosong
- ✅ Kriteria info card

**Form Structure:**

**Selection Section:**
```blade
4 fields in 1 row:
- Kelas (dropdown, trigger load siswa)
- Kriteria (dropdown, show info)
- Tahun Ajaran (auto-filled)
- Semester (auto-detect)

Kriteria Info Card:
- Displays: Bobot, Tipe
- Blue info box
```

**Student Table:**
```blade
Header:
- Student count badge
- Bulk action input + button

Table Columns:
1. No
2. Foto (circular)
3. NIS
4. Nama (hidden input siswa_id)
5. JK (icon)
6. Nilai (number input)
7. Status (auto-update badge)
```

**JavaScript Features:**
```javascript
// Load siswa list
function loadSiswaList() {
    fetch(`/api/siswa/by-kelas/${kelasId}`)
    renderSiswaTable()
}

// Render table dynamically
function renderSiswaTable() {
    // Create rows for each siswa
    // Add hidden inputs for siswa_id
    // Add number inputs for nilai
}

// Update status on nilai change
function updateNilaiStatus(input) {
    // Color-code based on nilai
    // Update status text
}

// Bulk apply nilai
function applyBulkNilai() {
    // Set all inputs to bulk value
    // Update all statuses
}

// Form validation before submit
document.getElementById('batchForm').addEventListener('submit', ...)
```

---

## 🎯 Fitur Umum di Semua Views

### Alert Messages
```blade
<!-- Success Alert -->
@if(session('success'))
<div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
    <i class="fas fa-check-circle text-green-500 mr-3"></i>
    <p class="text-green-700">{{ session('success') }}</p>
</div>
@endif

<!-- Error Alert -->
@if(session('error'))
<div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
    <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
    <p class="text-red-700">{{ session('error') }}</p>
</div>
@endif
```

### Error Summary
```blade
@if($errors->any())
<div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
    <p class="text-red-700 font-medium mb-2">
        Terdapat {{ $errors->count() }} kesalahan:
    </p>
    <ul class="list-disc list-inside">
        @foreach($errors->all() as $error)
        <li class="text-red-600 text-sm">{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
```

### Policy Checks
```blade
@can('create', App\Models\Siswa::class)
    <!-- Create button -->
@endcan

@can('update', $siswa)
    <!-- Edit button -->
@endcan

@can('delete', $siswa)
    <!-- Delete button -->
@endcan
```

### Delete Confirmation
```blade
<form action="{{ route('siswa.destroy', $siswa) }}" 
      method="POST" 
      onsubmit="return confirm('Yakin ingin menghapus?')">
    @csrf
    @method('DELETE')
    <button type="submit">Hapus</button>
</form>
```

---

## 🎨 Design System

### Colors
```css
Primary: 600/700 (blue)
Success: 500/600 (green)
Warning: 500/600 (yellow)
Danger: 500/600 (red)
Info: 500/600 (blue)
```

### Spacing
```css
Container: px-4 py-6
Card padding: p-6
Gap between elements: gap-4 / gap-6
```

### Typography
```css
Page Title: text-3xl font-bold
Section Title: text-xl font-semibold
Label: text-sm font-medium
Body: text-sm / text-base
```

### Components
```css
Button Primary: bg-primary-600 hover:bg-primary-700 text-white rounded-lg px-4 py-2
Button Secondary: bg-gray-200 hover:bg-gray-300 text-gray-700
Badge: px-2 py-1 text-xs rounded-full
Card: bg-white rounded-lg shadow-md
```

---

## 📡 API Endpoints yang Dibutuhkan

### Untuk AJAX Calls
```php
// routes/api.php

Route::get('/siswa/by-kelas/{kelas_id}', function($kelas_id) {
    return App\Models\Siswa::where('kelas_id', $kelas_id)
        ->where('status', 'aktif')
        ->select('id', 'nis', 'nama', 'jenis_kelamin', 'foto')
        ->orderBy('nama')
        ->get();
});
```

---

## ✅ Checklist Implementasi

### Siswa Module
- [x] siswa/index.blade.php
- [x] siswa/create.blade.php
- [x] siswa/edit.blade.php
- [x] siswa/show.blade.php

### Penilaian Module
- [x] penilaian/index.blade.php
- [x] penilaian/create-single.blade.php
- [x] penilaian/create-batch.blade.php

### Components
- [x] Alert messages (success/error)
- [x] Error validation summary
- [x] Policy-based access control
- [x] Delete confirmations
- [x] Empty states
- [x] Loading states
- [x] Image preview
- [x] Modal dialogs

---

## 🚀 Next Steps

### Yang Masih Perlu Dibuat:
1. **API Route** untuk `/api/siswa/by-kelas/{kelas_id}`
2. **Kriteria Views** (index, create, edit) - jika belum ada
3. **Kelas Views** (index, create, edit) - jika belum ada
4. **SAW/Ranking Views** - untuk menampilkan hasil perhitungan
5. **Report Views** - untuk laporan & export

### Optimasi yang Bisa Ditambahkan:
1. **Lazy loading** untuk foto besar
2. **Infinite scroll** untuk tabel panjang
3. **Real-time validation** dengan Alpine.js/Livewire
4. **Excel import** untuk bulk siswa
5. **Print CSS** untuk laporan

---

## 📝 Notes

- Semua views menggunakan Tailwind CSS
- Font Awesome untuk icons
- Layout menggunakan `@extends('layouts.app')`
- Push scripts menggunakan `@push('scripts')`
- Responsive design (mobile-first)
- Accessibility considerations (labels, alt text, etc.)

**Last Updated:** October 17, 2025
**Status:** ✅ COMPLETE - All views created and documented
