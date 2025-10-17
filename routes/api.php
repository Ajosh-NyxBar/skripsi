<?php

use Illuminate\Support\Facades\Route;
use App\Models\Siswa;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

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
