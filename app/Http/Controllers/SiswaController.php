<?php

namespace App\Http\Controllers;

use App\Models\{Guru, Siswa, Kelas, MataPelajaran, PenilaianSiswa};
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage};
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    /**
     * Display a listing of siswa with search and filters
     * K15: Authorization check
     * K33: Activity logging
     */
    public function index(Request $request)
    {
        // K15: Authorization
        $this->authorize('viewAny', Siswa::class);
        
        // Query dengan relationships
        $query = Siswa::with(['kelas'])
            ->orderBy('nama', 'asc');
        
        // K42: Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%");
            });
        }
        
        // Filter by kelas
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        
        // Filter by jenis kelamin
        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $siswa = $query->paginate(20);
        
        // Get all kelas for filter dropdown
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        
        // K33: Log access
        ActivityLogService::log(
            'access',
            'Siswa',
            'view_list',
            'User mengakses daftar siswa',
            null,
            ['filters' => $request->only(['search', 'kelas_id', 'status'])]
        );
        
        return view('siswa.index', compact('siswa', 'kelasList'));
    }
    
    /**
     * Show the form for creating a new siswa
     */
    public function create()
    {
        // K15: Authorization
        $this->authorize('create', Siswa::class);
        
        // Get all kelas for dropdown
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        
        return view('siswa.create', compact('kelasList'));
    }
    
    /**
     * Store a newly created siswa in database
     * K19-K25: Input validation and sanitization
     * K33: Activity logging
     * K57-K61: File upload validation
     */
    public function store(Request $request)
    {
        // K15: Authorization
        $this->authorize('create', Siswa::class);
        
        // K19-K25: Comprehensive validation
        $validated = $request->validate([
            'nis' => 'required|string|max:20|unique:siswa,nis',
            'nisn' => 'required|string|max:20|unique:siswa,nisn',
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date|before:today',
            'alamat' => 'required|string',
            'no_telepon' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:100|unique:siswa,email',
            'kelas_id' => 'required|exists:kelas,id',
            'nama_ayah' => 'nullable|string|max:100',
            'nama_ibu' => 'nullable|string|max:100',
            'no_telepon_ortu' => 'nullable|string|max:15',
            'status' => 'required|in:Aktif,Tidak Aktif,Lulus,Pindah,Keluar',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048', // K57: Max 2MB
        ], [
            // K30: Custom error messages in Indonesian
            'nis.required' => 'NIS wajib diisi',
            'nis.unique' => 'NIS sudah terdaftar',
            'nisn.required' => 'NISN wajib diisi',
            'nisn.unique' => 'NISN sudah terdaftar',
            'nama.required' => 'Nama wajib diisi',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini',
            'email.unique' => 'Email sudah terdaftar',
            'kelas_id.required' => 'Kelas wajib dipilih',
            'foto.image' => 'File harus berupa gambar',
            'foto.mimes' => 'Format gambar harus JPEG, JPG, atau PNG',
            'foto.max' => 'Ukuran gambar maksimal 2MB',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Handle foto upload jika ada
            if ($request->hasFile('foto')) {
                $validated['foto'] = $this->uploadFoto($request->file('foto'), $validated['nis']);
            }
            
            // Create siswa
            $siswa = Siswa::create($validated);
            
            DB::commit();
            
            // K33: Log creation with new values
            ActivityLogService::log(
                'create',
                'Siswa',
                'create',
                "Siswa baru ditambahkan: {$siswa->nama} (NIS: {$siswa->nis})",
                null,
                $validated
            );
            
            return redirect()
                ->route('siswa.index')
                ->with('success', 'Data siswa berhasil ditambahkan');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // K37: Error logging
            ActivityLogService::log(
                'error',
                'Siswa',
                'create_failed',
                "Gagal menambahkan siswa: {$e->getMessage()}",
                null,
                ['error' => $e->getMessage()]
            );
            
            return back()
                ->withErrors(['error' => 'Gagal menambahkan siswa. Silakan coba lagi.'])
                ->withInput();
        }
    }
    
    /**
     * Display the specified siswa with relations
     * K15: Authorization check
     */
    public function show($id)
    {
        // K15: Authorization
        $siswa = Siswa::with(['kelas', 'penilaian.kriteria', 'penilaian.mataPelajaran', 'hasilSaw'])
            ->findOrFail($id);
        
        $this->authorize('view', $siswa);
        
        // Get prestasi (ranking) terbaru
        $prestasiTerbaru = $siswa->hasilSaw()
            ->orderBy('tanggal_hitung', 'desc')
            ->first();
        
        // Get history penilaian
        $riwayatPenilaian = $siswa->penilaian()
            ->with(['mataPelajaran', 'kriteria'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // K33: Log access
        ActivityLogService::log(
            'access',
            'Siswa',
            'view_detail',
            "User melihat detail siswa: {$siswa->nama} (NIS: {$siswa->nis})"
        );
        
        return view('siswa.show', compact('siswa', 'prestasiTerbaru', 'riwayatPenilaian'));
    }
    
    /**
     * Show the form for editing the specified siswa
     */
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        
        // K15: Authorization
        $this->authorize('update', $siswa);
        
        // Get all kelas for dropdown
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        
        return view('siswa.edit', compact('siswa', 'kelasList'));
    }
    
    /**
     * Update the specified siswa in database
     * K19-K25: Input validation and sanitization
     * K33, K39: Activity logging with old/new values
     * K57-K61: File upload validation
     */
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        
        // K15: Authorization
        $this->authorize('update', $siswa);
        
        // K39: Store old values for audit trail
        $oldValues = $siswa->only([
            'nis', 'nisn', 'nama', 'jenis_kelamin', 'tempat_lahir',
            'tanggal_lahir', 'alamat', 'no_telepon', 'email', 'kelas_id',
            'nama_ayah', 'nama_ibu', 'no_telepon_ortu', 'status'
        ]);
        
        // K19-K25: Validation with unique check except current record
        $validated = $request->validate([
            'nis' => [
                'required',
                'string',
                'max:20',
                Rule::unique('siswa', 'nis')->ignore($siswa->id)
            ],
            'nisn' => [
                'required',
                'string',
                'max:20',
                Rule::unique('siswa', 'nisn')->ignore($siswa->id)
            ],
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date|before:today',
            'alamat' => 'required|string',
            'no_telepon' => 'nullable|string|max:15',
            'email' => [
                'nullable',
                'email',
                'max:100',
                Rule::unique('siswa', 'email')->ignore($siswa->id)
            ],
            'kelas_id' => 'required|exists:kelas,id',
            'nama_ayah' => 'nullable|string|max:100',
            'nama_ibu' => 'nullable|string|max:100',
            'no_telepon_ortu' => 'nullable|string|max:15',
            'status' => 'required|in:Aktif,Tidak Aktif,Lulus,Pindah,Keluar',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048', // K57: Max 2MB
        ], [
            // K30: Custom error messages
            'nis.unique' => 'NIS sudah digunakan oleh siswa lain',
            'nisn.unique' => 'NISN sudah digunakan oleh siswa lain',
            'email.unique' => 'Email sudah digunakan oleh siswa lain',
            'foto.max' => 'Ukuran foto maksimal 2MB',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Handle foto upload baru
            if ($request->hasFile('foto')) {
                // K59: Delete old foto
                if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
                    Storage::disk('public')->delete($siswa->foto);
                }
                
                $validated['foto'] = $this->uploadFoto($request->file('foto'), $validated['nis']);
            }
            
            // Update siswa
            $siswa->update($validated);
            
            DB::commit();
            
            // K33, K39: Log update with old and new values
            ActivityLogService::log(
                'update',
                'Siswa',
                'update',
                "Data siswa diperbarui: {$siswa->nama} (NIS: {$siswa->nis})",
                $oldValues,
                $validated
            );
            
            return redirect()
                ->route('siswa.show', $siswa->id)
                ->with('success', 'Data siswa berhasil diperbarui');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // K37: Error logging
            ActivityLogService::log(
                'error',
                'Siswa',
                'update_failed',
                "Gagal memperbarui siswa: {$e->getMessage()}",
                null,
                ['siswa_id' => $siswa->id, 'error' => $e->getMessage()]
            );
            
            return back()
                ->withErrors(['error' => 'Gagal memperbarui siswa. Silakan coba lagi.'])
                ->withInput();
        }
    }
    
    /**
     * Soft delete the specified siswa
     * K39: Maintain audit trail with soft delete
     * K33: Activity logging
     */
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        
        // K15: Authorization
        $this->authorize('delete', $siswa);
        
        DB::beginTransaction();
        
        try {
            // K39: Store siswa data before soft delete
            $siswaData = $siswa->only(['id', 'nis', 'nisn', 'nama', 'kelas_id', 'status']);
            
            // K39: Soft delete (tidak hapus fisik dari database)
            $siswa->delete();
            
            DB::commit();
            
            // K33: Log deletion
            ActivityLogService::log(
                'delete',
                'Siswa',
                'soft_delete',
                "Siswa dihapus (soft delete): {$siswa->nama} (NIS: {$siswa->nis})",
                $siswaData,
                null
            );
            
            return redirect()
                ->route('siswa.index')
                ->with('success', 'Data siswa berhasil dihapus');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // K37: Error logging
            ActivityLogService::log(
                'error',
                'Siswa',
                'delete_failed',
                "Gagal menghapus siswa: {$e->getMessage()}",
                null,
                ['siswa_id' => $siswa->id, 'error' => $e->getMessage()]
            );
            
            return back()
                ->withErrors(['error' => 'Gagal menghapus siswa. Silakan coba lagi.']);
        }
    }
    
    /**
     * Export siswa data to Excel/PDF
     * K41: Export functionality
     */
    public function export(Request $request)
    {
        // K15: Authorization
        $this->authorize('export', Siswa::class);
        
        $format = $request->input('format', 'excel'); // excel or pdf
        
        // Query data with filters
        $query = Siswa::with(['kelas'])->orderBy('nama', 'asc');
        
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $siswa = $query->get();
        
        // K33: Log export
        ActivityLogService::log(
            'export',
            'Siswa',
            'export_data',
            "User mengexport data siswa (Format: {$format}, Total: {$siswa->count()})",
            null,
            ['format' => $format, 'filters' => $request->only(['kelas_id', 'status'])]
        );
        
        // TODO: Implement actual export logic
        // For Excel: use Maatwebsite/Laravel-Excel package
        // For PDF: use barryvdh/laravel-dompdf package
        
        if ($format === 'excel') {
            // return Excel::download(new SiswaExport($siswa), 'data-siswa.xlsx');
            return response()->json(['message' => 'Excel export not yet implemented']);
        } else {
            // return PDF::loadView('siswa.pdf', compact('siswa'))->download('data-siswa.pdf');
            return response()->json(['message' => 'PDF export not yet implemented']);
        }
    }
    
    /**
     * Upload and process foto siswa
     * K57-K61: File upload security
     * - K57: File type validation (MIME type check)
     * - K58: File size validation (max 2MB)
     * - K59: Secure file storage
     * - K60: Random filename to prevent guessing
     * - K61: Strip metadata from image
     * 
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $nis
     * @return string Path to stored file
     */
    private function uploadFoto($file, $nis)
    {
        // K57, K58: Already validated in controller validation
        
        // K60: Generate secure random filename
        $extension = $file->getClientOriginalExtension();
        $filename = 'siswa_' . $nis . '_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
        
        // K59: Store in secure location
        $path = $file->storeAs('siswa/foto', $filename, 'public');
        
        // K61: Strip metadata using Intervention Image (if installed)
        // TODO: Implement metadata stripping
        // $img = Image::make(storage_path('app/public/' . $path));
        // $img->save(storage_path('app/public/' . $path), 80); // Save with 80% quality
        
        return $path;
    }
}
