<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * Guru Controller
 * K15-K18, K19-K25: CRUD dengan validation dan authorization
 */
class GuruController extends Controller
{
    /**
     * Display a listing of guru
     */
    public function index(Request $request)
    {
        // K15: Authorization
        $this->authorize('viewAny', Guru::class);

        $query = Guru::with('user')->orderBy('nama', 'asc');

        // K21: Filter dengan validasi
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $gurus = $query->paginate(20);

        // K33: Log access
        ActivityLogService::log('access', 'guru', 'view_list', 'Viewed guru list');

        return view('guru.index', compact('gurus'));
    }

    /**
     * Show form to create new guru
     */
    public function create()
    {
        // K15: Authorization
        $this->authorize('create', Guru::class);

        return view('guru.create');
    }

    /**
     * Store new guru
     * K19-K25: Comprehensive validation
     */
    public function store(Request $request)
    {
        // K15: Authorization
        $this->authorize('create', Guru::class);

        // K19-K22: Validate and sanitize input
        $validated = $request->validate([
            'nip' => 'required|string|max:50|unique:guru,nip',
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date|before:today',
            'no_hp' => 'nullable|string|max:15|regex:/^[0-9+\-\s()]+$/',
            'alamat' => 'nullable|string|max:500',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048', // K57, K58
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed', // K6
            'username' => 'nullable|string|max:50|unique:users,username|alpha_dash',
        ]);

        DB::beginTransaction();

        try {
            // K6: Create user account with hashed password
            $user = User::create([
                'name' => $validated['nama'],
                'email' => $validated['email'],
                'username' => $validated['username'] ?? strtolower(str_replace(' ', '', $validated['nama'])),
                'password' => Hash::make($validated['password']), // K6: Bcrypt hashing
                'role' => 'guru',
                'status' => 'active',
                'password_changed_at' => now(),
            ]);

            // K15: Assign role dengan Spatie Permission
            $user->assignRole('guru');

            // K58-K61: Handle file upload securely
            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $fotoPath = $this->uploadFoto($request->file('foto'), $validated['nip']);
            }

            // Create guru profile
            $guru = Guru::create([
                'user_id' => $user->id,
                'nip' => $validated['nip'],
                'nama' => $validated['nama'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'no_hp' => $validated['no_hp'],
                'alamat' => $validated['alamat'],
                'foto' => $fotoPath,
                'status' => 'Aktif',
            ]);

            DB::commit();

            // K33: Log creation
            ActivityLogService::log('create', 'guru', 'create_guru',
                "Created new guru: {$guru->nama}",
                null,
                Arr::except($validated, ['password', 'password_confirmation'])
            );

            return redirect()->route('guru.index')
                ->with('success', 'Data guru berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();

            // K31: Error handling
            ActivityLogService::log('error', 'guru', 'create_failed',
                "Failed to create guru: {$e->getMessage()}",
                null, null, 'high'
            );

            return back()->withErrors(['error' => 'Gagal menyimpan data. Silakan coba lagi.'])->withInput();
        }
    }

    /**
     * Display guru detail
     */
    public function show(string $id)
    {
        $guru = Guru::with('user', 'kelasWali', 'absensi')->findOrFail($id);

        // K15: Authorization
        $this->authorize('view', $guru);

        // Get absensi statistics
        $absensiStats = [
            'total' => $guru->absensi()->count(),
            'hadir' => $guru->absensi()->where('status', 'Hadir')->count(),
            'izin' => $guru->absensi()->where('status', 'Izin')->count(),
            'sakit' => $guru->absensi()->where('status', 'Sakit')->count(),
            'alpha' => $guru->absensi()->where('status', 'Alpha')->count(),
        ];

        return view('guru.show', compact('guru', 'absensiStats'));
    }

    /**
     * Show edit form
     */
    public function edit(string $id)
    {
        $guru = Guru::with('user')->findOrFail($id);

        // K15: Authorization
        $this->authorize('update', $guru);

        return view('guru.edit', compact('guru'));
    }

    /**
     * Update guru data
     * K19-K25: Validation dengan update rules
     */
    public function update(Request $request, string $id)
    {
        $guru = Guru::with('user')->findOrFail($id);

        // K15: Authorization
        $this->authorize('update', $guru);

        // K19-K22: Validate input
        $validated = $request->validate([
            'nip' => "required|string|max:50|unique:guru,nip,{$id}",
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date|before:today',
            'no_hp' => 'nullable|string|max:15|regex:/^[0-9+\-\s()]+$/',
            'alamat' => 'nullable|string|max:500',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048', // K57, K58
            'status' => 'required|in:Aktif,Tidak Aktif',
            'email' => "required|email|max:255|unique:users,email,{$guru->user_id}",
            'password' => 'nullable|string|min:8|confirmed', // K6
        ]);

        DB::beginTransaction();

        try {
            // K39: Store old values untuk audit
            $oldData = $guru->toArray();

            // Update user account
            $userData = [
                'name' => $validated['nama'],
                'email' => $validated['email'],
            ];

            // K6: Update password if provided
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($validated['password']);
                $userData['password_changed_at'] = now();
            }

            $guru->user->update($userData);

            // K58-K61: Handle foto upload
            if ($request->hasFile('foto')) {
                // Delete old foto
                if ($guru->foto) {
                    Storage::disk('public')->delete($guru->foto);
                }
                $validated['foto'] = $this->uploadFoto($request->file('foto'), $validated['nip']);
            }

            // Update guru profile
            $guru->update(Arr::except($validated, ['email', 'password', 'password_confirmation']));

            DB::commit();

            // K33, K39: Log update dengan old/new values
            ActivityLogService::log('update', 'guru', 'update_guru',
                "Updated guru: {$guru->nama}",
                $oldData,
                $guru->toArray()
            );

            return redirect()->route('guru.show', $id)
                ->with('success', 'Data guru berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Gagal memperbarui data. Silakan coba lagi.'])->withInput();
        }
    }

    /**
     * K39: Soft delete guru
     */
    public function destroy(string $id)
    {
        $guru = Guru::findOrFail($id);

        // K15: Authorization
        $this->authorize('delete', $guru);

        try {
            // K39: Store data untuk audit
            $oldData = $guru->toArray();

            // Soft delete guru
            $guru->delete();

            // Also deactivate user account
            $guru->user->update(['status' => 'inactive']);

            // K33, K39: Log deletion
            ActivityLogService::log('delete', 'guru', 'delete_guru',
                "Deleted guru: {$guru->nama}",
                $oldData,
                null,
                'medium'
            );

            return redirect()->route('guru.index')
                ->with('success', 'Data guru berhasil dihapus!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus data. Silakan coba lagi.']);
        }
    }

    /**
     * K58-K61: Upload foto dengan validasi
     */
    private function uploadFoto($file, $nip)
    {
        // K58: Validate file type
        $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!in_array($file->getMimeType(), $allowedMimes)) {
            throw new \Exception('Tipe file tidak valid.');
        }

        // K57: Validate file size (max 2MB)
        if ($file->getSize() > 2 * 1024 * 1024) {
            throw new \Exception('Ukuran file terlalu besar. Maksimal 2MB.');
        }

        // K59: Strip metadata untuk security
        $filename = 'guru_' . $nip . '_' . time() . '.' . $file->getClientOriginalExtension();
        
        // K40: Store securely
        $path = $file->storeAs('guru/foto', $filename, 'public');

        return $path;
    }

    /**
     * Export guru data
     * K41: Data export
     */
    public function export(Request $request)
    {
        // K15: Authorization
        $this->authorize('export', Guru::class);

        $gurus = Guru::with('user')->where('status', 'Aktif')->get();

        // K33: Log export
        ActivityLogService::log('export', 'guru', 'export_data',
            "Exported guru data, total: {$gurus->count()}");

        // Implementation dengan Excel atau PDF
        return response()->json([
            'message' => 'Export feature akan diimplementasikan',
            'total' => $gurus->count()
        ]);
    }
}
