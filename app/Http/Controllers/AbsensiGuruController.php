<?php

namespace App\Http\Controllers;

use App\Models\AbsensiGuru;
use App\Models\Guru;
use App\Services\QRCodeService;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Absensi Guru Controller
 * K15-K18, K52-K53: Access control and business logic
 */
class AbsensiGuruController extends Controller
{
    protected $qrCodeService;

    public function __construct(QRCodeService $qrCodeService)
    {
        $this->qrCodeService = $qrCodeService;
        // K15: Middleware untuk authorization akan ditambahkan
    }

    /**
     * Display a listing of the resource.
     * K15: Role-based access control
     */
    public function index(Request $request)
    {
        // K15: Authorization check
        $this->authorize('viewAny', AbsensiGuru::class);

        $query = AbsensiGuru::with(['guru.user', 'qrCode'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('waktu_absen', 'desc');

        // K21, K53: Filter dengan validasi
        if ($request->filled('tanggal_dari')) {
            $query->where('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->where('tanggal', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('guru_id')) {
            $query->where('guru_id', $request->guru_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $absensi = $query->paginate(20);

        // K33: Log access
        ActivityLogService::log('access', 'absensi', 'view_list', 
            'Viewed absensi list');

        return view('absensi.index', compact('absensi'));
    }

    /**
     * Show QR scan form
     */
    public function scan()
    {
        return view('absensi.scan');
    }

    /**
     * Store absensi via QR Code
     * K12, K18, K25: QR validation and SQL injection protection
     */
    public function store(Request $request)
    {
        // K19, K21: Validate input
        $validated = $request->validate([
            'qr_code' => 'required|string|max:255',
        ]);

        // K12, K18: Validate QR Code
        $validation = $this->qrCodeService->validateQRCode($validated['qr_code']);

        if (!$validation['valid']) {
            return response()->json([
                'success' => false,
                'message' => $validation['message'],
            ], 422);
        }

        $qrCode = $validation['qr_code'];
        $guru = Auth::user()->guru;

        if (!$guru) {
            return response()->json([
                'success' => false,
                'message' => 'Data guru tidak ditemukan.',
            ], 404);
        }

        // K52: Business logic - check if already absented today
        $today = now()->format('Y-m-d');
        $existingAbsensi = AbsensiGuru::where('guru_id', $guru->id)
            ->where('tanggal', $today)
            ->where('jenis', $qrCode->type === 'absensi_masuk' ? 'Masuk' : 'Keluar')
            ->first();

        if ($existingAbsensi) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absensi ' . 
                    ($qrCode->type === 'absensi_masuk' ? 'masuk' : 'keluar') . 
                    ' hari ini.',
            ], 422);
        }

        DB::beginTransaction();
        
        try {
            // K40: Store data securely
            $absensi = AbsensiGuru::create([
                'guru_id' => $guru->id,
                'qr_code_id' => $qrCode->id,
                'tanggal' => $today,
                'waktu_absen' => now(),
                'jenis' => $qrCode->type === 'absensi_masuk' ? 'Masuk' : 'Keluar',
                'status' => 'Hadir',
                'keterangan' => null,
                'lokasi_absen' => $request->ip(), // Store IP for verification
            ]);

            // K14: Increment QR usage
            $this->qrCodeService->incrementUsage($qrCode);

            DB::commit();

            // K33: Log absensi
            ActivityLogService::log('create', 'absensi', 'scan_qr',
                "Guru {$guru->nama} absen {$absensi->jenis}",
                null,
                [
                    'absensi_id' => $absensi->id,
                    'jenis' => $absensi->jenis,
                    'waktu' => $absensi->waktu_absen->format('H:i:s'),
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Absensi berhasil dicatat.',
                'data' => $absensi,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            // K31: Error handling
            ActivityLogService::log('error', 'absensi', 'scan_qr_failed',
                "Failed to record absensi: {$e->getMessage()}",
                null, null, 'high');

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan absensi.',
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $absensi = AbsensiGuru::with(['guru.user', 'qrCode'])->findOrFail($id);
        
        // K15: Authorization
        $this->authorize('view', $absensi);

        return view('absensi.show', compact('absensi'));
    }

    /**
     * Manual absensi entry (for admin/tata usaha)
     * K15, K17: Admin interface dengan proper authorization
     */
    public function createManual()
    {
        // K15: Only admin and tata_usaha can create manual entry
        $this->authorize('createManual', AbsensiGuru::class);

        $gurus = Guru::where('status', 'Aktif')->get();
        
        return view('absensi.create-manual', compact('gurus'));
    }

    /**
     * Store manual absensi
     */
    public function storeManual(Request $request)
    {
        // K15, K17: Authorization
        $this->authorize('createManual', AbsensiGuru::class);

        // K19-K22: Comprehensive validation
        $validated = $request->validate([
            'guru_id' => 'required|exists:guru,id',
            'tanggal' => 'required|date|before_or_equal:today',
            'jenis' => 'required|in:Masuk,Keluar',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha',
            'waktu_absen' => 'required|date_format:H:i',
            'keterangan' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        
        try {
            $waktuAbsen = \Carbon\Carbon::parse($validated['tanggal'] . ' ' . $validated['waktu_absen']);

            $absensi = AbsensiGuru::create([
                'guru_id' => $validated['guru_id'],
                'qr_code_id' => null, // Manual entry
                'tanggal' => $validated['tanggal'],
                'waktu_absen' => $waktuAbsen,
                'jenis' => $validated['jenis'],
                'status' => $validated['status'],
                'keterangan' => $validated['keterangan'],
                'is_manual' => true,
                'created_by' => Auth::id(),
            ]);

            DB::commit();

            // K33: Log manual entry
            ActivityLogService::log('create', 'absensi', 'manual_entry',
                "Manual absensi created for guru_id: {$validated['guru_id']}",
                null,
                $validated
            );

            return redirect()->route('absensi.index')
                ->with('success', 'Absensi manual berhasil ditambahkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withErrors(['error' => 'Gagal menyimpan absensi.'])
                ->withInput();
        }
    }

    /**
     * K39: Soft delete absensi
     */
    public function destroy(string $id)
    {
        $absensi = AbsensiGuru::findOrFail($id);
        
        // K15: Authorization
        $this->authorize('delete', $absensi);

        $oldData = $absensi->toArray();
        
        $absensi->delete(); // Soft delete

        // K33, K39: Log deletion
        ActivityLogService::log('delete', 'absensi', 'soft_delete',
            "Absensi deleted: {$id}",
            $oldData,
            null,
            'medium'
        );

        return redirect()->route('absensi.index')
            ->with('success', 'Absensi berhasil dihapus.');
    }
}

