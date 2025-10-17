<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Kriteria;
use App\Services\SAWService;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * SAW Controller
 * K52-K53: Business logic untuk perhitungan Simple Additive Weighting
 */
class SAWController extends Controller
{
    protected $sawService;

    public function __construct(SAWService $sawService)
    {
        $this->sawService = $sawService;
    }

    /**
     * Show SAW calculation form
     */
    public function index()
    {
        // K15: Authorization check
        $this->authorize('viewAny', 'App\Models\HasilSaw');

        $kelas = Kelas::where('status', 'Aktif')->get();
        $kriteria = Kriteria::where('status', 'Aktif')->get();

        // K53: Validate kriteria bobot
        $totalBobot = $kriteria->sum('bobot');
        $isBobotValid = abs($totalBobot - 100) < 0.01;

        return view('saw.index', compact('kelas', 'kriteria', 'totalBobot', 'isBobotValid'));
    }

    /**
     * Calculate SAW
     * K52-K53: Execute SAW algorithm dengan validasi
     */
    public function calculate(Request $request)
    {
        // K15: Authorization
        $this->authorize('calculate', 'App\Models\HasilSaw');

        // K19-K21: Validate input
        $validated = $request->validate([
            'semester' => 'required|in:Ganjil,Genap',
            'tahun_ajaran' => 'required|string|regex:/^\d{4}\/\d{4}$/',
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        try {
            DB::beginTransaction();

            // K52: Execute SAW calculation
            $hasil = $this->sawService->calculateSAW(
                $validated['semester'],
                $validated['tahun_ajaran'],
                $validated['kelas_id'] ?? null
            );

            // K40: Save results securely
            $this->sawService->saveResults(
                $hasil,
                $validated['semester'],
                $validated['tahun_ajaran']
            );

            DB::commit();

            // K33: Log success
            ActivityLogService::log('calculate', 'saw', 'calculate_success',
                "SAW calculation completed for {$validated['semester']} {$validated['tahun_ajaran']}",
                null,
                ['total_siswa' => count($hasil)]
            );

            return redirect()->route('saw.results', [
                'semester' => $validated['semester'],
                'tahun_ajaran' => $validated['tahun_ajaran'],
                'kelas_id' => $validated['kelas_id'] ?? null,
            ])->with('success', 'Perhitungan SAW berhasil! Total ' . count($hasil) . ' siswa dihitung.');

        } catch (\InvalidArgumentException $e) {
            DB::rollBack();
            
            // K30: User-friendly error message
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
            
        } catch (\Exception $e) {
            DB::rollBack();

            // K31, K33: Error handling and logging
            ActivityLogService::log('error', 'saw', 'calculate_failed',
                "SAW calculation failed: {$e->getMessage()}",
                null, null, 'high'
            );

            return back()->withErrors(['error' => 'Terjadi kesalahan saat menghitung. Silakan coba lagi.'])->withInput();
        }
    }

    /**
     * Show SAW results
     * K52: Display ranking results
     */
    public function results(Request $request)
    {
        // K15: Authorization
        $this->authorize('viewAny', 'App\Models\HasilSaw');

        // K19-K21: Validate query parameters
        $validated = $request->validate([
            'semester' => 'required|in:Ganjil,Genap',
            'tahun_ajaran' => 'required|string|regex:/^\d{4}\/\d{4}$/',
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        $hasil = $this->sawService->getResults(
            $validated['semester'],
            $validated['tahun_ajaran'],
            $validated['kelas_id'] ?? null
        );

        $kelas = Kelas::where('status', 'Aktif')->get();

        // K33: Log access
        ActivityLogService::log('access', 'saw', 'view_results',
            "Viewed SAW results for {$validated['semester']} {$validated['tahun_ajaran']}");

        return view('saw.results', compact('hasil', 'kelas', 'validated'));
    }

    /**
     * Show top performers
     */
    public function topPerformers(Request $request)
    {
        // K19-K21: Validate input
        $validated = $request->validate([
            'semester' => 'required|in:Ganjil,Genap',
            'tahun_ajaran' => 'required|string|regex:/^\d{4}\/\d{4}$/',
            'limit' => 'nullable|integer|min:1|max:50',
        ]);

        $topPerformers = $this->sawService->getTopPerformers(
            $validated['semester'],
            $validated['tahun_ajaran'],
            $validated['limit'] ?? 10
        );

        return view('saw.top-performers', compact('topPerformers', 'validated'));
    }

    /**
     * Export SAW results
     * K41: Data export functionality
     */
    public function export(Request $request)
    {
        // K15: Authorization
        $this->authorize('export', 'App\Models\HasilSaw');

        // K19-K21: Validate input
        $validated = $request->validate([
            'semester' => 'required|in:Ganjil,Genap',
            'tahun_ajaran' => 'required|string|regex:/^\d{4}\/\d{4}$/',
            'format' => 'required|in:excel,pdf',
        ]);

        $hasil = $this->sawService->getResults(
            $validated['semester'],
            $validated['tahun_ajaran']
        );

        // K33: Log export
        ActivityLogService::log('export', 'saw', 'export_results',
            "Exported SAW results as {$validated['format']}",
            null,
            $validated
        );

        if ($validated['format'] === 'excel') {
            return $this->exportExcel($hasil, $validated);
        } else {
            return $this->exportPdf($hasil, $validated);
        }
    }

    /**
     * Export to Excel
     */
    private function exportExcel($hasil, $validated)
    {
        // Implementation dengan PhpSpreadsheet atau Laravel Excel
        // Untuk sekarang return view download
        return response()->json([
            'message' => 'Excel export feature akan diimplementasikan',
            'data' => $hasil
        ]);
    }

    /**
     * Export to PDF
     */
    private function exportPdf($hasil, $validated)
    {
        // Implementation dengan DomPDF atau Snappy
        return response()->json([
            'message' => 'PDF export feature akan diimplementasikan',
            'data' => $hasil
        ]);
    }

    /**
     * Show SAW detail for specific student
     */
    public function detail(Request $request, $siswaId)
    {
        // K19-K21: Validate input
        $validated = $request->validate([
            'semester' => 'required|in:Ganjil,Genap',
            'tahun_ajaran' => 'required|string|regex:/^\d{4}\/\d{4}$/',
        ]);

        $hasil = \App\Models\HasilSaw::with('siswa.kelas')
            ->where('siswa_id', $siswaId)
            ->where('semester', $validated['semester'])
            ->where('tahun_ajaran', $validated['tahun_ajaran'])
            ->firstOrFail();

        // K69: Parse detail perhitungan
        $detailPerhitungan = $hasil->detail_perhitungan_array;

        return view('saw.detail', compact('hasil', 'detailPerhitungan', 'validated'));
    }
}
