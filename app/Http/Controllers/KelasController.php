<?php

namespace App\Http\Controllers;

use App\Models\{Kelas, Guru, Siswa};
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    /**
     * Display a listing of kelas
     * K15: Authorization check
     */
    public function index(Request $request)
    {
        // K15: Authorization
        $this->authorize('viewAny', Kelas::class);
        
        // Query dengan relationships
        $query = Kelas::with(['waliKelas.user'])->withCount('siswa')
            ->orderBy('nama_kelas', 'asc');
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_kelas', 'like', "%{$search}%");
        }
        
        $kelas = $query->paginate(20);
        
        // K33: Log access
        ActivityLogService::log(
            'access',
            'Kelas',
            'view_list',
            'User mengakses daftar kelas',
            null,
            ['filters' => $request->only(['search'])]
        );
        
        return view('kelas.index', compact('kelas'));
    }
    
    /**
     * Show the form for creating a new kelas
     */
    public function create()
    {
        // K15: Authorization
        $this->authorize('create', Kelas::class);
        
        // Get guru untuk dropdown wali kelas
        $guruList = Guru::with('user')
            ->where('status', 'Aktif')
            ->orderBy('nama')
            ->get();
        
        return view('kelas.create', compact('guruList'));
    }
    
    /**
     * Store a newly created kelas
     * K19-K25: Input validation
     * K33: Activity logging
     */
    public function store(Request $request)
    {
        // K15: Authorization
        $this->authorize('create', Kelas::class);
        
        // K19-K25: Validation
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas',
            'tingkat' => 'required|integer|between:1,12',
            'jurusan' => 'nullable|string|max:50',
            'tahun_ajaran' => 'required|string|regex:/^\d{4}\/\d{4}$/',
            'wali_kelas_id' => 'nullable|exists:guru,id',
        ], [
            // K30: Custom error messages
            'nama_kelas.required' => 'Nama kelas wajib diisi',
            'nama_kelas.unique' => 'Nama kelas sudah digunakan',
            'tingkat.required' => 'Tingkat kelas wajib diisi',
            'tingkat.between' => 'Tingkat kelas harus antara 1-12',
            'tahun_ajaran.required' => 'Tahun ajaran wajib diisi',
            'tahun_ajaran.regex' => 'Format tahun ajaran harus: YYYY/YYYY',
            'wali_kelas_id.exists' => 'Guru wali kelas tidak valid',
        ]);
        
        DB::beginTransaction();
        
        try {
            $kelas = Kelas::create($validated);
            
            DB::commit();
            
            // K33: Log creation
            ActivityLogService::log(
                'create',
                'Kelas',
                'create',
                "Kelas baru ditambahkan: {$kelas->nama_kelas}",
                null,
                $validated
            );
            
            return redirect()
                ->route('kelas.index')
                ->with('success', 'Data kelas berhasil ditambahkan');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // K37: Error logging
            ActivityLogService::log(
                'error',
                'Kelas',
                'create_failed',
                "Gagal menambahkan kelas: {$e->getMessage()}",
                null,
                ['error' => $e->getMessage()]
            );
            
            return back()
                ->withErrors(['error' => 'Gagal menambahkan kelas. Silakan coba lagi.'])
                ->withInput();
        }
    }
    
    /**
     * Display the specified kelas with siswa list
     */
    public function show($id)
    {
        $kelas = Kelas::with(['waliKelas.user', 'siswa' => function($q) {
            $q->orderBy('nama');
        }])->findOrFail($id);
        
        // K15: Authorization
        $this->authorize('view', $kelas);
        
        // K33: Log access
        ActivityLogService::log(
            'access',
            'Kelas',
            'view_detail',
            "User melihat detail kelas: {$kelas->nama_kelas}"
        );
        
        return view('kelas.show', compact('kelas'));
    }
    
    /**
     * Show the form for editing the specified kelas
     */
    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        
        // K15: Authorization
        $this->authorize('update', $kelas);
        
        // Get guru untuk dropdown wali kelas
        $guruList = Guru::with('user')
            ->where('status', 'Aktif')
            ->orderBy('nama')
            ->get();
        
        return view('kelas.edit', compact('kelas', 'guruList'));
    }
    
    /**
     * Update the specified kelas
     * K19-K25: Input validation
     * K33, K39: Activity logging with old/new values
     */
    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);
        
        // K15: Authorization
        $this->authorize('update', $kelas);
        
        // K39: Store old values
        $oldValues = $kelas->only(['nama_kelas', 'tingkat', 'jurusan', 'tahun_ajaran', 'wali_kelas_id']);
        
        // K19-K25: Validation
        $validated = $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kelas', 'nama_kelas')->ignore($kelas->id)
            ],
            'tingkat' => 'required|integer|between:1,12',
            'jurusan' => 'nullable|string|max:50',
            'tahun_ajaran' => 'required|string|regex:/^\d{4}\/\d{4}$/',
            'wali_kelas_id' => 'nullable|exists:guru,id',
        ], [
            'nama_kelas.unique' => 'Nama kelas sudah digunakan oleh kelas lain',
            'tahun_ajaran.regex' => 'Format tahun ajaran harus: YYYY/YYYY',
        ]);
        
        DB::beginTransaction();
        
        try {
            $kelas->update($validated);
            
            DB::commit();
            
            // K33, K39: Log update
            ActivityLogService::log(
                'update',
                'Kelas',
                'update',
                "Data kelas diperbarui: {$kelas->nama_kelas}",
                $oldValues,
                $validated
            );
            
            return redirect()
                ->route('kelas.show', $kelas->id)
                ->with('success', 'Data kelas berhasil diperbarui');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // K37: Error logging
            ActivityLogService::log(
                'error',
                'Kelas',
                'update_failed',
                "Gagal memperbarui kelas: {$e->getMessage()}",
                null,
                ['kelas_id' => $kelas->id, 'error' => $e->getMessage()]
            );
            
            return back()
                ->withErrors(['error' => 'Gagal memperbarui kelas. Silakan coba lagi.'])
                ->withInput();
        }
    }
    
    /**
     * Soft delete the specified kelas
     * K39: Maintain audit trail
     */
    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        
        // K15: Authorization
        $this->authorize('delete', $kelas);
        
        // Check if kelas has siswa
        $jumlahSiswa = $kelas->siswa()->count();
        
        if ($jumlahSiswa > 0) {
            return back()->withErrors([
                'error' => "Tidak dapat menghapus kelas {$kelas->nama_kelas} karena masih memiliki {$jumlahSiswa} siswa. Pindahkan siswa terlebih dahulu."
            ]);
        }
        
        DB::beginTransaction();
        
        try {
            // K39: Store data before soft delete
            $kelasData = $kelas->only(['id', 'nama_kelas', 'tingkat', 'jurusan']);
            
            // Soft delete
            $kelas->delete();
            
            DB::commit();
            
            // K33: Log deletion
            ActivityLogService::log(
                'delete',
                'Kelas',
                'soft_delete',
                "Kelas dihapus (soft delete): {$kelas->nama_kelas}",
                $kelasData,
                null
            );
            
            return redirect()
                ->route('kelas.index')
                ->with('success', 'Data kelas berhasil dihapus');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // K37: Error logging
            ActivityLogService::log(
                'error',
                'Kelas',
                'delete_failed',
                "Gagal menghapus kelas: {$e->getMessage()}",
                null,
                ['kelas_id' => $kelas->id, 'error' => $e->getMessage()]
            );
            
            return back()->withErrors(['error' => 'Gagal menghapus kelas. Silakan coba lagi.']);
        }
    }
}
