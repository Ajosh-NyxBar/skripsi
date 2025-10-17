<?php

namespace App\Http\Controllers;

use App\Models\{Siswa, PenilaianSiswa, Kriteria, MataPelajaran, Kelas};
use App\Services\{ActivityLogService, SAWService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Auth};
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class PenilaianSiswaController extends Controller
{
    /**
     * Display a listing of penilaian with filters
     * K15: Authorization check
     */
    public function index(Request $request)
    {
        // K15: Authorization
        $this->authorize('viewAny', PenilaianSiswa::class);
        
        // Query dengan relationships
        $query = PenilaianSiswa::with(['siswa.kelas', 'mataPelajaran', 'kriteria'])
            ->orderBy('created_at', 'desc');
        
        // Filter by siswa
        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }
        
        // Filter by kelas
        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }
        
        // Filter by mata pelajaran
        if ($request->filled('mata_pelajaran_id')) {
            $query->where('mata_pelajaran_id', $request->mata_pelajaran_id);
        }
        
        // Filter by semester
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }
        
        // Filter by tahun ajaran
        if ($request->filled('tahun_ajaran')) {
            $query->where('tahun_ajaran', $request->tahun_ajaran);
        }
        
        $penilaian = $query->paginate(20);
        
        // Get dropdown data
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $mataPelajaranList = MataPelajaran::orderBy('nama_pelajaran')->get();
        
        // K33: Log access
        ActivityLogService::log(
            'access',
            'Penilaian',
            'view_list',
            'User mengakses daftar penilaian siswa',
            null,
            ['filters' => $request->only(['siswa_id', 'kelas_id', 'mata_pelajaran_id', 'semester', 'tahun_ajaran'])]
        );
        
        return view('penilaian.index', compact('penilaian', 'kelasList', 'mataPelajaranList'));
    }
    
    /**
     * Show the form for creating penilaian (single siswa)
     */
    public function create(Request $request)
    {
        // K15: Authorization
        $this->authorize('create', PenilaianSiswa::class);
        
        // Get siswa if provided in query string
        $siswa = null;
        if ($request->filled('siswa_id')) {
            $siswa = Siswa::with('kelas')->findOrFail($request->siswa_id);
        }
        
        // Get dropdown data
        $siswaList = Siswa::with('kelas')
            ->where('status', 'Aktif')
            ->orderBy('nama')
            ->get();
        
        $mataPelajaranList = MataPelajaran::orderBy('nama_pelajaran')->get();
        $kriteriaList = Kriteria::orderBy('kode_kriteria')->get();
        
        // Current semester & tahun ajaran
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        
        // Semester: 1 (Jul-Dec), 2 (Jan-Jun)
        $defaultSemester = $currentMonth >= 7 ? 1 : 2;
        $defaultTahunAjaran = $currentMonth >= 7 
            ? $currentYear . '/' . ($currentYear + 1)
            : ($currentYear - 1) . '/' . $currentYear;
        
        return view('penilaian.create', compact(
            'siswa',
            'siswaList',
            'mataPelajaranList',
            'kriteriaList',
            'defaultSemester',
            'defaultTahunAjaran'
        ));
    }
    
    /**
     * Store penilaian for single siswa
     * K19-K25: Input validation
     * K33: Activity logging
     */
    public function store(Request $request)
    {
        // K15: Authorization
        $this->authorize('create', PenilaianSiswa::class);
        
        // K19-K25: Validation
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'semester' => 'required|in:1,2',
            'tahun_ajaran' => 'required|string|regex:/^\d{4}\/\d{4}$/',
            'nilai.*' => 'required|numeric|min:0|max:100', // Array of kriteria nilai
        ], [
            // K30: Custom error messages
            'siswa_id.required' => 'Siswa wajib dipilih',
            'mata_pelajaran_id.required' => 'Mata pelajaran wajib dipilih',
            'semester.required' => 'Semester wajib dipilih',
            'tahun_ajaran.regex' => 'Format tahun ajaran harus: YYYY/YYYY',
            'nilai.*.required' => 'Semua nilai kriteria wajib diisi',
            'nilai.*.min' => 'Nilai minimal 0',
            'nilai.*.max' => 'Nilai maksimal 100',
        ]);
        
        DB::beginTransaction();
        
        try {
            $siswa = Siswa::findOrFail($validated['siswa_id']);
            $mataPelajaran = MataPelajaran::findOrFail($validated['mata_pelajaran_id']);
            
            // Loop through kriteria and create penilaian
            $kriteriaList = Kriteria::all();
            $createdCount = 0;
            
            foreach ($kriteriaList as $kriteria) {
                $nilai = $request->input('nilai.' . $kriteria->id);
                
                if ($nilai !== null) {
                    // Check if already exists (unique constraint)
                    $existing = PenilaianSiswa::where([
                        'siswa_id' => $validated['siswa_id'],
                        'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
                        'kriteria_id' => $kriteria->id,
                        'semester' => $validated['semester'],
                        'tahun_ajaran' => $validated['tahun_ajaran'],
                    ])->first();
                    
                    if ($existing) {
                        // Update existing
                        $existing->update(['nilai' => $nilai]);
                    } else {
                        // Create new
                        PenilaianSiswa::create([
                            'siswa_id' => $validated['siswa_id'],
                            'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
                            'kriteria_id' => $kriteria->id,
                            'nilai' => $nilai,
                            'semester' => $validated['semester'],
                            'tahun_ajaran' => $validated['tahun_ajaran'],
                        ]);
                    }
                    
                    $createdCount++;
                }
            }
            
            DB::commit();
            
            // K33: Log creation
            ActivityLogService::log(
                'create',
                'Penilaian',
                'create',
                "Penilaian siswa ditambahkan: {$siswa->nama} - {$mataPelajaran->nama_pelajaran} ({$createdCount} kriteria)",
                null,
                $validated
            );
            
            return redirect()
                ->route('penilaian.index')
                ->with('success', "Penilaian berhasil ditambahkan ({$createdCount} kriteria)");
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // K37: Error logging
            ActivityLogService::log(
                'error',
                'Penilaian',
                'create_failed',
                "Gagal menambahkan penilaian: {$e->getMessage()}",
                null,
                ['error' => $e->getMessage()]
            );
            
            return back()
                ->withErrors(['error' => 'Gagal menambahkan penilaian. Silakan coba lagi.'])
                ->withInput();
        }
    }
    
    /**
     * Display the specified penilaian detail
     */
    public function show($id)
    {
        $penilaian = PenilaianSiswa::with(['siswa.kelas', 'mataPelajaran', 'kriteria'])
            ->findOrFail($id);
        
        // K15: Authorization
        $this->authorize('view', $penilaian);
        
        // K33: Log access
        ActivityLogService::log(
            'access',
            'Penilaian',
            'view_detail',
            "User melihat detail penilaian ID: {$penilaian->id}"
        );
        
        return view('penilaian.show', compact('penilaian'));
    }
    
    /**
     * Show the form for editing penilaian (by siswa + mapel + semester)
     */
    public function edit($id)
    {
        $penilaian = PenilaianSiswa::with(['siswa.kelas', 'mataPelajaran', 'kriteria'])
            ->findOrFail($id);
        
        // K15: Authorization
        $this->authorize('update', $penilaian);
        
        // Get all penilaian for this siswa + mapel + semester + tahun
        $allPenilaianForSet = PenilaianSiswa::with('kriteria')
            ->where('siswa_id', $penilaian->siswa_id)
            ->where('mata_pelajaran_id', $penilaian->mata_pelajaran_id)
            ->where('semester', $penilaian->semester)
            ->where('tahun_ajaran', $penilaian->tahun_ajaran)
            ->get();
        
        // Get all kriteria
        $kriteriaList = Kriteria::orderBy('kode_kriteria')->get();
        
        return view('penilaian.edit', compact('penilaian', 'allPenilaianForSet', 'kriteriaList'));
    }
    
    /**
     * Update the specified penilaian
     * K19-K25: Input validation
     * K33, K39: Activity logging
     */
    public function update(Request $request, $id)
    {
        $penilaian = PenilaianSiswa::findOrFail($id);
        
        // K15: Authorization
        $this->authorize('update', $penilaian);
        
        // K39: Store old values
        $oldValues = [
            'siswa_id' => $penilaian->siswa_id,
            'mata_pelajaran_id' => $penilaian->mata_pelajaran_id,
            'semester' => $penilaian->semester,
            'tahun_ajaran' => $penilaian->tahun_ajaran,
        ];
        
        // K19-K25: Validation
        $validated = $request->validate([
            'nilai.*' => 'required|numeric|min:0|max:100',
        ], [
            'nilai.*.required' => 'Semua nilai wajib diisi',
            'nilai.*.min' => 'Nilai minimal 0',
            'nilai.*.max' => 'Nilai maksimal 100',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Update all penilaian for this set
            $updatedCount = 0;
            
            foreach ($request->nilai as $kriteriaId => $nilai) {
                PenilaianSiswa::where('siswa_id', $penilaian->siswa_id)
                    ->where('mata_pelajaran_id', $penilaian->mata_pelajaran_id)
                    ->where('kriteria_id', $kriteriaId)
                    ->where('semester', $penilaian->semester)
                    ->where('tahun_ajaran', $penilaian->tahun_ajaran)
                    ->update(['nilai' => $nilai]);
                
                $updatedCount++;
            }
            
            DB::commit();
            
            // K33, K39: Log update
            ActivityLogService::log(
                'update',
                'Penilaian',
                'update',
                "Penilaian diperbarui: {$penilaian->siswa->nama} - {$penilaian->mataPelajaran->nama_pelajaran} ({$updatedCount} kriteria)",
                $oldValues,
                $validated
            );
            
            return redirect()
                ->route('penilaian.index')
                ->with('success', 'Penilaian berhasil diperbarui');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // K37: Error logging
            ActivityLogService::log(
                'error',
                'Penilaian',
                'update_failed',
                "Gagal memperbarui penilaian: {$e->getMessage()}",
                null,
                ['penilaian_id' => $penilaian->id, 'error' => $e->getMessage()]
            );
            
            return back()
                ->withErrors(['error' => 'Gagal memperbarui penilaian. Silakan coba lagi.'])
                ->withInput();
        }
    }
    
    /**
     * Remove the specified penilaian (and all related kriteria)
     * K33: Activity logging
     */
    public function destroy($id)
    {
        $penilaian = PenilaianSiswa::with(['siswa', 'mataPelajaran'])
            ->findOrFail($id);
        
        // K15: Authorization
        $this->authorize('delete', $penilaian);
        
        DB::beginTransaction();
        
        try {
            // Delete all penilaian for this siswa + mapel + semester + tahun
            $deletedCount = PenilaianSiswa::where('siswa_id', $penilaian->siswa_id)
                ->where('mata_pelajaran_id', $penilaian->mata_pelajaran_id)
                ->where('semester', $penilaian->semester)
                ->where('tahun_ajaran', $penilaian->tahun_ajaran)
                ->delete();
            
            DB::commit();
            
            // K33: Log deletion
            ActivityLogService::log(
                'delete',
                'Penilaian',
                'delete',
                "Penilaian dihapus: {$penilaian->siswa->nama} - {$penilaian->mataPelajaran->nama_pelajaran} ({$deletedCount} kriteria)",
                [
                    'siswa_id' => $penilaian->siswa_id,
                    'mata_pelajaran_id' => $penilaian->mata_pelajaran_id,
                    'semester' => $penilaian->semester,
                    'tahun_ajaran' => $penilaian->tahun_ajaran,
                ],
                null
            );
            
            return redirect()
                ->route('penilaian.index')
                ->with('success', 'Penilaian berhasil dihapus');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // K37: Error logging
            ActivityLogService::log(
                'error',
                'Penilaian',
                'delete_failed',
                "Gagal menghapus penilaian: {$e->getMessage()}",
                null,
                ['penilaian_id' => $penilaian->id, 'error' => $e->getMessage()]
            );
            
            return back()
                ->withErrors(['error' => 'Gagal menghapus penilaian. Silakan coba lagi.']);
        }
    }
    
    /**
     * Show batch input form (multiple siswa in a class)
     */
    public function createBatch(Request $request)
    {
        // K15: Authorization
        $this->authorize('create', PenilaianSiswa::class);
        
        $kelas = null;
        $siswaList = collect();
        
        if ($request->filled('kelas_id')) {
            $kelas = Kelas::findOrFail($request->kelas_id);
            $siswaList = Siswa::where('kelas_id', $kelas->id)
                ->where('status', 'Aktif')
                ->orderBy('nama')
                ->get();
        }
        
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $mataPelajaranList = MataPelajaran::orderBy('nama_pelajaran')->get();
        $kriteriaList = Kriteria::orderBy('kode_kriteria')->get();
        
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        
        $defaultSemester = $currentMonth >= 7 ? 1 : 2;
        $defaultTahunAjaran = $currentMonth >= 7 
            ? $currentYear . '/' . ($currentYear + 1)
            : ($currentYear - 1) . '/' . $currentYear;
        
        return view('penilaian.create-batch', compact(
            'kelas',
            'siswaList',
            'kelasList',
            'mataPelajaranList',
            'kriteriaList',
            'defaultSemester',
            'defaultTahunAjaran'
        ));
    }
    
    /**
     * Store batch penilaian (multiple siswa at once)
     * K19-K25: Input validation
     * K33: Activity logging
     */
    public function storeBatch(Request $request)
    {
        // K15: Authorization
        $this->authorize('create', PenilaianSiswa::class);
        
        // K19-K25: Validation
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'semester' => 'required|in:1,2',
            'tahun_ajaran' => 'required|string|regex:/^\d{4}\/\d{4}$/',
            'nilai.*.*' => 'nullable|numeric|min:0|max:100', // nilai[siswa_id][kriteria_id]
        ], [
            'kelas_id.required' => 'Kelas wajib dipilih',
            'mata_pelajaran_id.required' => 'Mata pelajaran wajib dipilih',
            'nilai.*.*.min' => 'Nilai minimal 0',
            'nilai.*.*.max' => 'Nilai maksimal 100',
        ]);
        
        DB::beginTransaction();
        
        try {
            $kelas = Kelas::findOrFail($validated['kelas_id']);
            $mataPelajaran = MataPelajaran::findOrFail($validated['mata_pelajaran_id']);
            
            $siswaCount = 0;
            $nilaiCount = 0;
            
            if ($request->has('nilai')) {
                foreach ($request->nilai as $siswaId => $kriteriaValues) {
                    $siswa = Siswa::find($siswaId);
                    
                    if (!$siswa || $siswa->kelas_id != $validated['kelas_id']) {
                        continue;
                    }
                    
                    $hasSomeValue = false;
                    
                    foreach ($kriteriaValues as $kriteriaId => $nilai) {
                        if ($nilai !== null && $nilai !== '') {
                            $hasSomeValue = true;
                            
                            PenilaianSiswa::updateOrCreate(
                                [
                                    'siswa_id' => $siswaId,
                                    'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
                                    'kriteria_id' => $kriteriaId,
                                    'semester' => $validated['semester'],
                                    'tahun_ajaran' => $validated['tahun_ajaran'],
                                ],
                                ['nilai' => $nilai]
                            );
                            
                            $nilaiCount++;
                        }
                    }
                    
                    if ($hasSomeValue) {
                        $siswaCount++;
                    }
                }
            }
            
            DB::commit();
            
            // K33: Log batch creation
            ActivityLogService::log(
                'create',
                'Penilaian',
                'create_batch',
                "Batch penilaian ditambahkan: {$kelas->nama_kelas} - {$mataPelajaran->nama_pelajaran} ({$siswaCount} siswa, {$nilaiCount} nilai)",
                null,
                [
                    'kelas_id' => $validated['kelas_id'],
                    'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
                    'semester' => $validated['semester'],
                    'tahun_ajaran' => $validated['tahun_ajaran'],
                    'siswa_count' => $siswaCount,
                    'nilai_count' => $nilaiCount,
                ]
            );
            
            return redirect()
                ->route('penilaian.index')
                ->with('success', "Penilaian berhasil ditambahkan untuk {$siswaCount} siswa ({$nilaiCount} nilai)");
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            ActivityLogService::log(
                'error',
                'Penilaian',
                'create_batch_failed',
                "Gagal menambahkan batch penilaian: {$e->getMessage()}",
                null,
                ['error' => $e->getMessage()]
            );
            
            return back()
                ->withErrors(['error' => 'Gagal menambahkan penilaian. Silakan coba lagi.'])
                ->withInput();
        }
    }
}
