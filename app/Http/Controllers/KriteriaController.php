<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KriteriaController extends Controller
{
    /**
     * Display a listing of kriteria
     * K15: Authorization check
     */
    public function index(Request $request)
    {
        // K15: Authorization
        $this->authorize('viewAny', Kriteria::class);
        
        // Query kriteria ordered by kode
        $kriteria = Kriteria::orderBy('kode_kriteria', 'asc')->get();
        
        // Calculate total bobot
        $totalBobot = $kriteria->sum('bobot');
        
        // K33: Log access
        ActivityLogService::log(
            'access',
            'Kriteria',
            'view_list',
            'User mengakses daftar kriteria SAW'
        );
        
        return view('kriteria.index', compact('kriteria', 'totalBobot'));
    }
    
    /**
     * Show the form for creating a new kriteria
     */
    public function create()
    {
        // K15: Authorization
        $this->authorize('create', Kriteria::class);
        
        // Get current total bobot
        $totalBobot = Kriteria::sum('bobot');
        $sisaBobot = 100 - $totalBobot;
        
        return view('kriteria.create', compact('totalBobot', 'sisaBobot'));
    }
    
    /**
     * Store a newly created kriteria
     * K19-K25: Input validation
     * K33: Activity logging
     * K53: Total bobot must equal 100
     */
    public function store(Request $request)
    {
        // K15: Authorization
        $this->authorize('create', Kriteria::class);
        
        // K19-K25: Validation
        $validated = $request->validate([
            'kode_kriteria' => 'required|string|max:10|unique:kriteria,kode_kriteria',
            'nama_kriteria' => 'required|string|max:100',
            'bobot' => 'required|numeric|min:0|max:100',
            'tipe' => 'required|in:Benefit,Cost',
            'deskripsi' => 'nullable|string',
        ], [
            // K30: Custom error messages
            'kode_kriteria.required' => 'Kode kriteria wajib diisi',
            'kode_kriteria.unique' => 'Kode kriteria sudah digunakan',
            'nama_kriteria.required' => 'Nama kriteria wajib diisi',
            'bobot.required' => 'Bobot wajib diisi',
            'bobot.min' => 'Bobot minimal 0',
            'bobot.max' => 'Bobot maksimal 100',
            'tipe.required' => 'Tipe kriteria wajib dipilih',
            'tipe.in' => 'Tipe kriteria harus Benefit atau Cost',
        ]);
        
        // K53: Check total bobot tidak melebihi 100
        $currentTotalBobot = Kriteria::sum('bobot');
        $newTotalBobot = $currentTotalBobot + $validated['bobot'];
        
        if ($newTotalBobot > 100) {
            $sisaBobot = 100 - $currentTotalBobot;
            return back()
                ->withErrors(['bobot' => "Total bobot tidak boleh melebihi 100. Sisa bobot tersedia: {$sisaBobot}%"])
                ->withInput();
        }
        
        DB::beginTransaction();
        
        try {
            $kriteria = Kriteria::create($validated);
            
            DB::commit();
            
            // K33: Log creation
            ActivityLogService::log(
                'create',
                'Kriteria',
                'create',
                "Kriteria SAW baru ditambahkan: {$kriteria->nama_kriteria} (Bobot: {$kriteria->bobot}%)",
                null,
                $validated
            );
            
            return redirect()
                ->route('kriteria.index')
                ->with('success', 'Data kriteria berhasil ditambahkan');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // K37: Error logging
            ActivityLogService::log(
                'error',
                'Kriteria',
                'create_failed',
                "Gagal menambahkan kriteria: {$e->getMessage()}",
                null,
                ['error' => $e->getMessage()]
            );
            
            return back()
                ->withErrors(['error' => 'Gagal menambahkan kriteria. Silakan coba lagi.'])
                ->withInput();
        }
    }
    
    /**
     * Display the specified kriteria
     */
    public function show($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        
        // K15: Authorization
        $this->authorize('view', $kriteria);
        
        // K33: Log access
        ActivityLogService::log(
            'access',
            'Kriteria',
            'view_detail',
            "User melihat detail kriteria: {$kriteria->nama_kriteria}"
        );
        
        return view('kriteria.show', compact('kriteria'));
    }
    
    /**
     * Show the form for editing the specified kriteria
     */
    public function edit($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        
        // K15: Authorization
        $this->authorize('update', $kriteria);
        
        // Get current total bobot excluding this kriteria
        $totalBobotLain = Kriteria::where('id', '!=', $kriteria->id)->sum('bobot');
        $sisaBobot = 100 - $totalBobotLain;
        
        return view('kriteria.edit', compact('kriteria', 'totalBobotLain', 'sisaBobot'));
    }
    
    /**
     * Update the specified kriteria
     * K19-K25: Input validation
     * K33, K39: Activity logging
     * K53: Total bobot validation
     */
    public function update(Request $request, $id)
    {
        $kriteria = Kriteria::findOrFail($id);
        
        // K15: Authorization
        $this->authorize('update', $kriteria);
        
        // K39: Store old values
        $oldValues = $kriteria->only(['kode_kriteria', 'nama_kriteria', 'bobot', 'tipe', 'deskripsi']);
        
        // K19-K25: Validation
        $validated = $request->validate([
            'kode_kriteria' => [
                'required',
                'string',
                'max:10',
                Rule::unique('kriteria', 'kode_kriteria')->ignore($kriteria->id)
            ],
            'nama_kriteria' => 'required|string|max:100',
            'bobot' => 'required|numeric|min:0|max:100',
            'tipe' => 'required|in:Benefit,Cost',
            'deskripsi' => 'nullable|string',
        ], [
            'kode_kriteria.unique' => 'Kode kriteria sudah digunakan oleh kriteria lain',
        ]);
        
        // K53: Check total bobot tidak melebihi 100
        $totalBobotLain = Kriteria::where('id', '!=', $kriteria->id)->sum('bobot');
        $newTotalBobot = $totalBobotLain + $validated['bobot'];
        
        if ($newTotalBobot > 100) {
            $sisaBobot = 100 - $totalBobotLain;
            return back()
                ->withErrors(['bobot' => "Total bobot tidak boleh melebihi 100. Sisa bobot tersedia: {$sisaBobot}%"])
                ->withInput();
        }
        
        DB::beginTransaction();
        
        try {
            $kriteria->update($validated);
            
            DB::commit();
            
            // K33, K39: Log update
            ActivityLogService::log(
                'update',
                'Kriteria',
                'update',
                "Data kriteria diperbarui: {$kriteria->nama_kriteria}",
                $oldValues,
                $validated
            );
            
            return redirect()
                ->route('kriteria.show', $kriteria->id)
                ->with('success', 'Data kriteria berhasil diperbarui');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // K37: Error logging
            ActivityLogService::log(
                'error',
                'Kriteria',
                'update_failed',
                "Gagal memperbarui kriteria: {$e->getMessage()}",
                null,
                ['kriteria_id' => $kriteria->id, 'error' => $e->getMessage()]
            );
            
            return back()
                ->withErrors(['error' => 'Gagal memperbarui kriteria. Silakan coba lagi.'])
                ->withInput();
        }
    }
    
    /**
     * Soft delete the specified kriteria
     * K39: Maintain audit trail
     */
    public function destroy($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        
        // K15: Authorization
        $this->authorize('delete', $kriteria);
        
        DB::beginTransaction();
        
        try {
            // K39: Store data before soft delete
            $kriteriaData = $kriteria->only(['id', 'kode_kriteria', 'nama_kriteria', 'bobot']);
            
            // Soft delete
            $kriteria->delete();
            
            DB::commit();
            
            // K33: Log deletion
            ActivityLogService::log(
                'delete',
                'Kriteria',
                'soft_delete',
                "Kriteria dihapus (soft delete): {$kriteria->nama_kriteria}",
                $kriteriaData,
                null
            );
            
            return redirect()
                ->route('kriteria.index')
                ->with('success', 'Data kriteria berhasil dihapus');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // K37: Error logging
            ActivityLogService::log(
                'error',
                'Kriteria',
                'delete_failed',
                "Gagal menghapus kriteria: {$e->getMessage()}",
                null,
                ['kriteria_id' => $kriteria->id, 'error' => $e->getMessage()]
            );
            
            return back()->withErrors(['error' => 'Gagal menghapus kriteria. Silakan coba lagi.']);
        }
    }
}
