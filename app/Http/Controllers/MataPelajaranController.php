<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MataPelajaranController extends Controller
{
    /**
     * Display a listing of mata pelajaran
     * K15: Authorization check
     */
    public function index(Request $request)
    {
        // K15: Authorization
        $this->authorize('viewAny', MataPelajaran::class);
        
        // Query with search
        $query = MataPelajaran::orderBy('nama_pelajaran', 'asc');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_pelajaran', 'like', "%{$search}%")
                  ->orWhere('kode_pelajaran', 'like', "%{$search}%");
            });
        }
        
        $mataPelajaran = $query->paginate(20);
        
        // K33: Log access
        ActivityLogService::log(
            'access',
            'MataPelajaran',
            'view_list',
            'User mengakses daftar mata pelajaran',
            null,
            ['filters' => $request->only(['search'])]
        );
        
        return view('mata-pelajaran.index', compact('mataPelajaran'));
    }
    
    /**
     * Show the form for creating a new mata pelajaran
     */
    public function create()
    {
        // K15: Authorization
        $this->authorize('create', MataPelajaran::class);
        
        return view('mata-pelajaran.create');
    }
    
    /**
     * Store a newly created mata pelajaran
     * K19-K25: Input validation
     * K33: Activity logging
     */
    public function store(Request $request)
    {
        // K15: Authorization
        $this->authorize('create', MataPelajaran::class);
        
        // K19-K25: Validation
        $validated = $request->validate([
            'kode_pelajaran' => 'required|string|max:20|unique:mata_pelajaran,kode_pelajaran',
            'nama_pelajaran' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ], [
            // K30: Custom error messages
            'kode_pelajaran.required' => 'Kode pelajaran wajib diisi',
            'kode_pelajaran.unique' => 'Kode pelajaran sudah digunakan',
            'nama_pelajaran.required' => 'Nama pelajaran wajib diisi',
        ]);
        
        DB::beginTransaction();
        
        try {
            $mataPelajaran = MataPelajaran::create($validated);
            
            DB::commit();
            
            // K33: Log creation
            ActivityLogService::log(
                'create',
                'MataPelajaran',
                'create',
                "Mata pelajaran baru ditambahkan: {$mataPelajaran->nama_pelajaran}",
                null,
                $validated
            );
            
            return redirect()
                ->route('mata-pelajaran.index')
                ->with('success', 'Data mata pelajaran berhasil ditambahkan');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // K37: Error logging
            ActivityLogService::log(
                'error',
                'MataPelajaran',
                'create_failed',
                "Gagal menambahkan mata pelajaran: {$e->getMessage()}",
                null,
                ['error' => $e->getMessage()]
            );
            
            return back()
                ->withErrors(['error' => 'Gagal menambahkan mata pelajaran. Silakan coba lagi.'])
                ->withInput();
        }
    }
    
    /**
     * Display the specified mata pelajaran
     */
    public function show($id)
    {
        $mataPelajaran = MataPelajaran::findOrFail($id);
        
        // K15: Authorization
        $this->authorize('view', $mataPelajaran);
        
        // K33: Log access
        ActivityLogService::log(
            'access',
            'MataPelajaran',
            'view_detail',
            "User melihat detail mata pelajaran: {$mataPelajaran->nama_pelajaran}"
        );
        
        return view('mata-pelajaran.show', compact('mataPelajaran'));
    }
    
    /**
     * Show the form for editing the specified mata pelajaran
     */
    public function edit($id)
    {
        $mataPelajaran = MataPelajaran::findOrFail($id);
        
        // K15: Authorization
        $this->authorize('update', $mataPelajaran);
        
        return view('mata-pelajaran.edit', compact('mataPelajaran'));
    }
    
    /**
     * Update the specified mata pelajaran
     * K19-K25: Input validation
     * K33, K39: Activity logging
     */
    public function update(Request $request, $id)
    {
        $mataPelajaran = MataPelajaran::findOrFail($id);
        
        // K15: Authorization
        $this->authorize('update', $mataPelajaran);
        
        // K39: Store old values
        $oldValues = $mataPelajaran->only(['kode_pelajaran', 'nama_pelajaran', 'deskripsi']);
        
        // K19-K25: Validation
        $validated = $request->validate([
            'kode_pelajaran' => [
                'required',
                'string',
                'max:20',
                Rule::unique('mata_pelajaran', 'kode_pelajaran')->ignore($mataPelajaran->id)
            ],
            'nama_pelajaran' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ], [
            'kode_pelajaran.unique' => 'Kode pelajaran sudah digunakan oleh mata pelajaran lain',
        ]);
        
        DB::beginTransaction();
        
        try {
            $mataPelajaran->update($validated);
            
            DB::commit();
            
            // K33, K39: Log update
            ActivityLogService::log(
                'update',
                'MataPelajaran',
                'update',
                "Data mata pelajaran diperbarui: {$mataPelajaran->nama_pelajaran}",
                $oldValues,
                $validated
            );
            
            return redirect()
                ->route('mata-pelajaran.show', $mataPelajaran->id)
                ->with('success', 'Data mata pelajaran berhasil diperbarui');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // K37: Error logging
            ActivityLogService::log(
                'error',
                'MataPelajaran',
                'update_failed',
                "Gagal memperbarui mata pelajaran: {$e->getMessage()}",
                null,
                ['mata_pelajaran_id' => $mataPelajaran->id, 'error' => $e->getMessage()]
            );
            
            return back()
                ->withErrors(['error' => 'Gagal memperbarui mata pelajaran. Silakan coba lagi.'])
                ->withInput();
        }
    }
    
    /**
     * Soft delete the specified mata pelajaran
     * K39: Maintain audit trail
     */
    public function destroy($id)
    {
        $mataPelajaran = MataPelajaran::findOrFail($id);
        
        // K15: Authorization
        $this->authorize('delete', $mataPelajaran);
        
        DB::beginTransaction();
        
        try {
            // K39: Store data before soft delete
            $mataPelajaranData = $mataPelajaran->only(['id', 'kode_pelajaran', 'nama_pelajaran']);
            
            // Soft delete
            $mataPelajaran->delete();
            
            DB::commit();
            
            // K33: Log deletion
            ActivityLogService::log(
                'delete',
                'MataPelajaran',
                'soft_delete',
                "Mata pelajaran dihapus (soft delete): {$mataPelajaran->nama_pelajaran}",
                $mataPelajaranData,
                null
            );
            
            return redirect()
                ->route('mata-pelajaran.index')
                ->with('success', 'Data mata pelajaran berhasil dihapus');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // K37: Error logging
            ActivityLogService::log(
                'error',
                'MataPelajaran',
                'delete_failed',
                "Gagal menghapus mata pelajaran: {$e->getMessage()}",
                null,
                ['mata_pelajaran_id' => $mataPelajaran->id, 'error' => $e->getMessage()]
            );
            
            return back()->withErrors(['error' => 'Gagal menghapus mata pelajaran. Silakan coba lagi.']);
        }
    }
}
