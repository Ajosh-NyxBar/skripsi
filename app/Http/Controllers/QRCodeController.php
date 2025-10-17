<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use App\Services\QRCodeService;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Carbon\Carbon;

/**
 * QR Code Controller
 * K26-K29: Generate dan manage QR Codes dengan enkripsi
 */
class QRCodeController extends Controller
{
    protected $qrCodeService;

    public function __construct(QRCodeService $qrCodeService)
    {
        $this->qrCodeService = $qrCodeService;
    }

    /**
     * Display a listing of QR codes
     */
    public function index(Request $request)
    {
        // K15: Authorization
        $this->authorize('viewAny', QrCode::class);

        $query = QrCode::with('creator')
            ->orderBy('tanggal_berlaku', 'desc')
            ->orderBy('created_at', 'desc');

        // K21: Filter with validation
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('tanggal')) {
            $query->where('tanggal_berlaku', $request->tanggal);
        }

        if ($request->filled('status')) {
            $isActive = $request->status === 'active';
            $query->where('is_active', $isActive);
        }

        $qrCodes = $query->paginate(20);

        // K33: Log access
        ActivityLogService::log('access', 'qr_code', 'view_list', 'Viewed QR codes list');

        return view('qrcode.index', compact('qrCodes'));
    }

    /**
     * Show form to create QR code
     */
    public function create()
    {
        // K15: Authorization
        $this->authorize('create', QrCode::class);

        return view('qrcode.create');
    }

    /**
     * Generate new QR code
     * K26-K29: Secure QR generation
     */
    public function store(Request $request)
    {
        // K15: Authorization
        $this->authorize('create', QrCode::class);

        // K19-K21: Validate input
        $validated = $request->validate([
            'type' => 'required|in:absensi_masuk,absensi_keluar',
            'tanggal_berlaku' => 'required|date|after_or_equal:today',
            'max_usage' => 'nullable|integer|min:1|max:1000',
        ]);

        try {
            $tanggal = new \DateTime($validated['tanggal_berlaku']);
            $maxUsage = $validated['max_usage'] ?? 1;

            // K26-K29: Generate secure QR code
            $qrCode = $this->qrCodeService->generateQRCode(
                $validated['type'],
                $tanggal,
                $maxUsage
            );

            return redirect()->route('qrcode.show', $qrCode->id)
                ->with('success', 'QR Code berhasil dibuat!');

        } catch (\Exception $e) {
            // K31: Error handling
            ActivityLogService::log('error', 'qr_code', 'generate_failed',
                "Failed to generate QR code: {$e->getMessage()}",
                null, null, 'medium'
            );

            return back()->withErrors(['error' => 'Gagal membuat QR Code. Silakan coba lagi.'])->withInput();
        }
    }

    /**
     * Display QR code with image
     */
    public function show($id)
    {
        $qrCode = QrCode::with('creator')->findOrFail($id);

        // K15: Authorization
        $this->authorize('view', $qrCode);

        // Generate QR image
        $qrImage = $this->qrCodeService->generateQRImage($qrCode);

        // Check if expired
        $isExpired = now() > $qrCode->berlaku_sampai;
        $isActive = $qrCode->is_active && !$isExpired;

        return view('qrcode.show', compact('qrCode', 'qrImage', 'isExpired', 'isActive'));
    }

    /**
     * Download QR code as image
     * K41: Export functionality
     */
    public function download($id)
    {
        $qrCode = QrCode::findOrFail($id);

        // K15: Authorization
        $this->authorize('view', $qrCode);

        // Generate QR image
        $qrImageBase64 = $this->qrCodeService->generateQRImage($qrCode);
        $qrImageBinary = base64_decode($qrImageBase64);

        // K33: Log download
        ActivityLogService::log('download', 'qr_code', 'download_qr',
            "Downloaded QR code ID: {$id}");

        $filename = "QR_{$qrCode->type}_{$qrCode->tanggal_berlaku->format('Ymd')}.png";

        return response($qrImageBinary)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    /**
     * Generate QR codes for multiple days
     * K17: Admin bulk operation
     */
    public function bulkGenerate(Request $request)
    {
        // K15: Authorization - only admin
        $this->authorize('bulkGenerate', QrCode::class);

        // K19-K21: Validate input
        $validated = $request->validate([
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'generate_masuk' => 'required|boolean',
            'generate_keluar' => 'required|boolean',
        ]);

        try {
            $tanggalMulai = Carbon::parse($validated['tanggal_mulai']);
            $tanggalSelesai = Carbon::parse($validated['tanggal_selesai']);

            // K53: Validate date range (max 30 days)
            if ($tanggalMulai->diffInDays($tanggalSelesai) > 30) {
                return back()->withErrors(['error' => 'Maksimal generate untuk 30 hari.'])->withInput();
            }

            $generated = [];
            $currentDate = $tanggalMulai->copy();

            while ($currentDate <= $tanggalSelesai) {
                // Generate QR for absensi masuk
                if ($validated['generate_masuk']) {
                    $qr = $this->qrCodeService->generateQRCode(
                        'absensi_masuk',
                        new \DateTime($currentDate->toDateString()),
                        9999 // High limit for bulk
                    );
                    $generated[] = $qr;
                }

                // Generate QR for absensi keluar
                if ($validated['generate_keluar']) {
                    $qr = $this->qrCodeService->generateQRCode(
                        'absensi_keluar',
                        new \DateTime($currentDate->toDateString()),
                        9999
                    );
                    $generated[] = $qr;
                }

                $currentDate->addDay();
            }

            // K33: Log bulk generation
            ActivityLogService::log('create', 'qr_code', 'bulk_generate',
                "Bulk generated " . count($generated) . " QR codes",
                null,
                [
                    'tanggal_mulai' => $validated['tanggal_mulai'],
                    'tanggal_selesai' => $validated['tanggal_selesai'],
                    'total' => count($generated),
                ]
            );

            return redirect()->route('qrcode.index')
                ->with('success', 'Berhasil generate ' . count($generated) . ' QR Code!');

        } catch (\Exception $e) {
            // K31: Error handling
            return back()->withErrors(['error' => 'Gagal generate QR Code. Silakan coba lagi.'])->withInput();
        }
    }

    /**
     * Deactivate QR code
     * K39: Safe deactivation
     */
    public function deactivate($id)
    {
        $qrCode = QrCode::findOrFail($id);

        // K15: Authorization
        $this->authorize('deactivate', $qrCode);

        $oldStatus = $qrCode->is_active;
        $qrCode->update(['is_active' => false]);

        // K33, K39: Log deactivation
        ActivityLogService::log('update', 'qr_code', 'deactivate',
            "Deactivated QR code ID: {$id}",
            ['is_active' => $oldStatus],
            ['is_active' => false]
        );

        return back()->with('success', 'QR Code berhasil dinonaktifkan.');
    }

    /**
     * Reactivate QR code
     */
    public function activate($id)
    {
        $qrCode = QrCode::findOrFail($id);

        // K15: Authorization
        $this->authorize('activate', $qrCode);

        // K53: Check if expired
        if (now() > $qrCode->berlaku_sampai) {
            return back()->withErrors(['error' => 'QR Code sudah kadaluarsa dan tidak dapat diaktifkan kembali.']);
        }

        $oldStatus = $qrCode->is_active;
        $qrCode->update(['is_active' => true]);

        // K33: Log activation
        ActivityLogService::log('update', 'qr_code', 'activate',
            "Activated QR code ID: {$id}",
            ['is_active' => $oldStatus],
            ['is_active' => true]
        );

        return back()->with('success', 'QR Code berhasil diaktifkan.');
    }

    /**
     * Cleanup expired QR codes
     * K51: Automated maintenance
     */
    public function cleanup()
    {
        // K15: Authorization - admin only
        $this->authorize('cleanup', QrCode::class);

        $count = $this->qrCodeService->deactivateExpiredQRCodes();

        return back()->with('success', "Berhasil menonaktifkan {$count} QR Code yang kadaluarsa.");
    }

    /**
     * API: Validate QR code
     * K12, K18: QR validation endpoint
     */
    public function validate(Request $request)
    {
        // K19-K21: Validate input
        $validated = $request->validate([
            'code' => 'required|string',
        ]);

        // K12, K18: Validate QR code
        $result = $this->qrCodeService->validateQRCode($validated['code']);

        return response()->json($result);
    }
}
