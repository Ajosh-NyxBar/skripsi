# API Endpoint untuk Views AJAX

## Endpoint yang Diperlukan

### 1. Get Siswa by Kelas

**File:** `routes/api.php`

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Models\Siswa;

// Get siswa by kelas (untuk dropdown AJAX)
Route::get('/siswa/by-kelas/{kelas_id}', function($kelas_id) {
    try {
        $siswa = Siswa::where('kelas_id', $kelas_id)
            ->where('status', 'aktif')
            ->select('id', 'nis', 'nisn', 'nama', 'jenis_kelamin', 'foto')
            ->orderBy('nama', 'asc')
            ->get();

        return response()->json($siswa);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Gagal memuat data siswa'
        ], 500);
    }
});
```

## Cara Implementasi

1. Buka file `routes/api.php`
2. Tambahkan kode di atas
3. Pastikan middleware `api` sudah aktif (biasanya default di Laravel)

## Response Format

```json
[
    {
        "id": 1,
        "nis": "12345",
        "nisn": "0123456789",
        "nama": "Ahmad Rizki",
        "jenis_kelamin": "L",
        "foto": "siswa/foto1.jpg"
    },
    {
        "id": 2,
        "nis": "12346",
        "nisn": "0123456790",
        "nama": "Siti Aminah",
        "jenis_kelamin": "P",
        "foto": null
    }
]
```

## Digunakan Oleh

- `penilaian/create-single.blade.php` - Load siswa saat kelas dipilih
- `penilaian/create-batch.blade.php` - Load siswa list untuk batch input

## Testing

Tes dengan curl atau browser:
```bash
# Test endpoint
curl http://localhost:8000/api/siswa/by-kelas/1

# Atau buka di browser
http://localhost:8000/api/siswa/by-kelas/1
```

## Security Notes

- ✅ Hanya siswa dengan status 'aktif' yang dikembalikan
- ✅ Select hanya field yang diperlukan (tidak full model)
- ✅ Ordered by nama untuk UX yang lebih baik
- ✅ Try-catch untuk error handling
- ⚠️ Optional: Tambahkan middleware auth jika diperlukan

```php
// Jika perlu authentication
Route::middleware('auth:sanctum')->get('/siswa/by-kelas/{kelas_id}', ...);
```
