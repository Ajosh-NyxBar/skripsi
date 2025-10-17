<?php

namespace App\Http\Controllers;

use App\Models\{Guru, Siswa, Kelas, AbsensiGuru, HasilSaw, QrCode, User};
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Main dashboard - redirect berdasarkan role
     * K15: Role-based access control
     */
    public function index()
    {
        $user = Auth::user();
        
        // K33: Log dashboard access
        // TEMPORARY DISABLED for debugging
        // ActivityLogService::log(
        //     'access',
        //     'Dashboard',
        //     'view',
        //     'User mengakses dashboard utama'
        // );
        
        // Return view berdasarkan role pertama user
        if ($user->hasRole('admin')) {
            return $this->adminDashboard();
        } elseif ($user->hasRole('kepala_sekolah')) {
            return $this->kepalaSekolahDashboard();
        } elseif ($user->hasRole('guru')) {
            return $this->guruDashboard();
        } elseif ($user->hasRole('tata_usaha')) {
            return $this->tataUsahaDashboard();
        }
        
        // Default jika tidak ada role - redirect ke login dengan pesan
        Auth::logout();
        return redirect()->route('login')
            ->with('error', 'Akun Anda belum memiliki role yang valid. Silakan hubungi administrator.');
    }
    
    /**
     * Dashboard Admin - Full statistics
     * K15: Admin dapat melihat semua statistik sistem
     */
    public function adminDashboard()
    {
        // K15: Authorization - TEMPORARY DISABLED for debugging
        // $this->authorize('viewAdminDashboard', User::class);
        
        try {
            // Statistik Umum
            $stats = [
                'totalGuru' => Guru::count(),
                'totalSiswa' => Siswa::count(),
                'totalKelas' => Kelas::count(),
                'totalUser' => User::count(),
                'guruAktif' => Guru::whereHas('absensi', function($q) {
                    $q->where('tanggal', '>=', Carbon::now()->subDays(30));
                })->count(),
            ];
            
            // Absensi Hari Ini
            $absensiHariIni = AbsensiGuru::whereDate('tanggal', Carbon::today())
                ->with('guru')
                ->orderBy('waktu_absen', 'desc')
                ->limit(10)
                ->get();
            
            $stats['totalAbsensiHariIni'] = AbsensiGuru::whereDate('tanggal', Carbon::today())->count();
            $stats['qrCodeAktif'] = QrCode::where('is_active', true)
                ->where('tanggal_berlaku', '>=', Carbon::today())
                ->count();
            
            // Top 5 Performers Bulan Ini
            $topPerformers = HasilSaw::with('siswa')
                ->whereMonth('tanggal_hitung', Carbon::now()->month)
                ->whereYear('tanggal_hitung', Carbon::now()->year)
                ->orderBy('peringkat', 'asc')
                ->limit(5)
                ->get();
            
            // Grafik Absensi 7 Hari Terakhir
            $absensiChart = $this->getAbsensiChartData(7);
            
            // Failed Login Attempts Today (K54) - Check if table exists
            try {
                $stats['failedLoginToday'] = DB::table('login_attempts')
                    ->whereDate('attempted_at', Carbon::today())
                    ->where('success', false)
                    ->count();
            } catch (\Exception $e) {
                $stats['failedLoginToday'] = 0;
            }
            
            // Recent Activity Logs - Check if table exists
            try {
                $recentActivities = DB::table('activity_logs')
                    ->join('users', 'activity_logs.user_id', '=', 'users.id')
                    ->select('activity_logs.*', 'users.name as user_name')
                    ->orderBy('activity_logs.created_at', 'desc')
                    ->limit(10)
                    ->get();
            } catch (\Exception $e) {
                $recentActivities = collect();
            }
            
            // K33: Log access - TEMPORARY DISABLED
            // ActivityLogService::log('access', 'Dashboard', 'view_admin', 'Admin mengakses dashboard');
            
            return view('dashboard.admin', compact('stats', 'absensiHariIni', 'topPerformers', 'absensiChart', 'recentActivities'));
        } catch (\Exception $e) {
            return view('errors.dashboard-error', ['error' => $e->getMessage(), 'role' => 'Admin']);
        }
    }
    
    /**
     * Dashboard Kepala Sekolah - Reports and charts
     * K15: Kepala Sekolah dapat melihat laporan dan grafik
     */
    public function kepalaSekolahDashboard()
    {
        // K15: Authorization - TEMPORARY DISABLED
        // $this->authorize('viewKepalaSekolahDashboard', User::class);
        
        $stats = [
            'totalGuru' => Guru::count(),
            'totalSiswa' => Siswa::count(),
            'totalKelas' => Kelas::count(),
        ];
        
        // Statistik Absensi Bulan Ini
        $absensiStats = $this->getAbsensiStatsBulanIni();
        
        // Top 10 Performers Bulan Ini
        $topPerformers = HasilSaw::with('siswa.kelas')
            ->whereMonth('tanggal_hitung', Carbon::now()->month)
            ->whereYear('tanggal_hitung', Carbon::now()->year)
            ->orderBy('peringkat', 'asc')
            ->limit(10)
            ->get();
        
        // Grafik Absensi 30 Hari
        $absensiChart = $this->getAbsensiChartData(30);
        
        // Grafik Performa per Kelas
        $performaPerKelas = $this->getPerformaPerKelas();
        
        // Tingkat Kehadiran Guru
        $tingkatKehadiran = $this->getTingkatKehadiranGuru();
        
        // K33: Log access
        ActivityLogService::log('access', 'Dashboard', 'view_kepala_sekolah', 'Kepala Sekolah mengakses dashboard');
        
        return view('dashboard.kepala-sekolah', compact('stats', 'absensiStats', 'topPerformers', 'absensiChart', 'performaPerKelas', 'tingkatKehadiran'));
    }
    
    /**
     * Dashboard Guru - Personal attendance and class info
     * K15: Guru hanya dapat melihat data terkait dirinya sendiri
     */
    public function guruDashboard()
    {
        // K15: Authorization - TEMPORARY DISABLED
        // $this->authorize('viewGuruDashboard', User::class);
        
        $user = Auth::user();
        $guru = Guru::where('user_id', $user->id)->first();
        
        // If guru not found, show message
        if (!$guru) {
            return view('dashboard.guru', [
                'error' => 'Data guru tidak ditemukan. Silakan hubungi administrator.',
                'stats' => [],
                'absensiChart' => [],
            ]);
        }
        
        // Statistik Absensi Bulan Ini
        $stats = [
            'totalAbsensi' => AbsensiGuru::where('guru_id', $guru->id)
                ->whereMonth('tanggal', Carbon::now()->month)->count(),
            'absensiMasuk' => AbsensiGuru::where('guru_id', $guru->id)
                ->whereMonth('tanggal', Carbon::now()->month)
                ->where('jenis', 'Masuk')->count(),
            'absensiKeluar' => AbsensiGuru::where('guru_id', $guru->id)
                ->whereMonth('tanggal', Carbon::now()->month)
                ->where('jenis', 'Keluar')->count(),
        ];
        
        // Riwayat Absensi 7 Hari Terakhir
        $riwayatAbsensi = AbsensiGuru::where('guru_id', $guru->id)
            ->where('tanggal', '>=', Carbon::now()->subDays(7))
            ->orderBy('tanggal', 'desc')
            ->orderBy('waktu_absen', 'desc')
            ->get();
        
        // Kelas Wali
        $kelasWali = Kelas::where('wali_kelas_id', $guru->id)->first();
        $siswaDiKelas = null;
        $topSiswa = null;
        
        if ($kelasWali) {
            $siswaDiKelas = Siswa::where('kelas_id', $kelasWali->id)->count();
            $topSiswa = HasilSaw::with('siswa')
                ->whereHas('siswa', fn($q) => $q->where('kelas_id', $kelasWali->id))
                ->whereMonth('tanggal_hitung', Carbon::now()->month)
                ->orderBy('peringkat', 'asc')
                ->limit(5)
                ->get();
        }
        
        // Grafik Absensi 30 Hari
        $absensiChart = $this->getAbsensiGuruChartData($guru->id, 30);
        
        // Status Absensi Hari Ini
        $absensiHariIni = AbsensiGuru::where('guru_id', $guru->id)
            ->whereDate('tanggal', Carbon::today())
            ->get();
        
        $sudahAbsenMasuk = $absensiHariIni->where('jenis', 'Masuk')->isNotEmpty();
        $sudahAbsenKeluar = $absensiHariIni->where('jenis', 'Keluar')->isNotEmpty();
        
        // K33: Log access
        ActivityLogService::log('access', 'Dashboard', 'view_guru', 'Guru mengakses dashboard pribadi');
        
        return view('dashboard.guru', compact('guru', 'stats', 'riwayatAbsensi', 'kelasWali', 'siswaDiKelas', 'topSiswa', 'absensiChart', 'sudahAbsenMasuk', 'sudahAbsenKeluar'));
    }
    
    /**
     * Dashboard Tata Usaha - Master data statistics
     * K15: TU dapat melihat data master dan statistik umum
     */
    public function tataUsahaDashboard()
    {
        // K15: Authorization - TEMPORARY DISABLED
        // $this->authorize('viewTataUsahaDashboard', User::class);
        
        // Statistik Data Master
        $stats = [
            'totalGuru' => Guru::count(),
            'totalGuruAktif' => Guru::where('status', 'Aktif')->count(),
            'totalSiswa' => Siswa::count(),
            'totalSiswaAktif' => Siswa::where('status', 'Aktif')->count(),
            'totalKelas' => Kelas::count(),
            'totalQrCode' => QrCode::count(),
            'qrCodeAktif' => QrCode::where('is_active', true)
                ->where('tanggal_berlaku', '>=', Carbon::today())->count(),
            'totalAbsensiHariIni' => AbsensiGuru::whereDate('tanggal', Carbon::today())->count(),
        ];
        
        // Distribusi Siswa per Kelas
        $siswaPerKelas = Kelas::withCount('siswa')
            ->orderBy('nama_kelas')
            ->get();
        
        // Data Terbaru
        $guruTerbaru = Guru::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        $siswaTerbaru = Siswa::with('kelas')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Recent Activity Logs (Data Master only)
        $recentActivities = DB::table('activity_logs')
            ->join('users', 'activity_logs.user_id', '=', 'users.id')
            ->select('activity_logs.*', 'users.name as user_name')
            ->whereIn('activity_logs.module', ['Guru', 'Siswa', 'Kelas', 'QRCode'])
            ->orderBy('activity_logs.created_at', 'desc')
            ->limit(10)
            ->get();
        
        // K33: Log access
        ActivityLogService::log('access', 'Dashboard', 'view_tata_usaha', 'Tata Usaha mengakses dashboard');
        
        return view('dashboard.tata-usaha', compact('stats', 'siswaPerKelas', 'guruTerbaru', 'siswaTerbaru', 'recentActivities'));
    }
    
    // ============================================
    // HELPER METHODS
    // ============================================
    
    /**
     * Get chart data untuk absensi (semua guru)
     */
    private function getAbsensiChartData($days = 7)
    {
        $dates = [];
        $masukData = [];
        $keluarData = [];
        
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $dates[] = Carbon::parse($date)->format('d M');
            
            $masukData[] = AbsensiGuru::whereDate('tanggal', $date)
                ->where('jenis', 'Masuk')->count();
            
            $keluarData[] = AbsensiGuru::whereDate('tanggal', $date)
                ->where('jenis', 'Keluar')->count();
        }
        
        return [
            'labels' => $dates,
            'masuk' => $masukData,
            'keluar' => $keluarData,
        ];
    }
    
    /**
     * Get chart data untuk absensi guru tertentu
     */
    private function getAbsensiGuruChartData($guruId, $days = 30)
    {
        $dates = [];
        $masukData = [];
        $keluarData = [];
        
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $dates[] = Carbon::parse($date)->format('d M');
            
            $masukData[] = AbsensiGuru::where('guru_id', $guruId)
                ->whereDate('tanggal', $date)
                ->where('jenis', 'Masuk')->count();
            
            $keluarData[] = AbsensiGuru::where('guru_id', $guruId)
                ->whereDate('tanggal', $date)
                ->where('jenis', 'Keluar')->count();
        }
        
        return [
            'labels' => $dates,
            'masuk' => $masukData,
            'keluar' => $keluarData,
        ];
    }
    
    /**
     * Get statistik absensi bulan ini
     */
    private function getAbsensiStatsBulanIni()
    {
        return [
            'total' => AbsensiGuru::whereMonth('tanggal', Carbon::now()->month)
                ->whereYear('tanggal', Carbon::now()->year)->count(),
            'masuk' => AbsensiGuru::whereMonth('tanggal', Carbon::now()->month)
                ->whereYear('tanggal', Carbon::now()->year)
                ->where('jenis', 'Masuk')->count(),
            'keluar' => AbsensiGuru::whereMonth('tanggal', Carbon::now()->month)
                ->whereYear('tanggal', Carbon::now()->year)
                ->where('jenis', 'Keluar')->count(),
            'terlambat' => AbsensiGuru::whereMonth('tanggal', Carbon::now()->month)
                ->whereYear('tanggal', Carbon::now()->year)
                ->where('jenis', 'Masuk')
                ->where('status', 'Terlambat')->count(),
        ];
    }
    
    /**
     * Get performa siswa per kelas
     */
    private function getPerformaPerKelas()
    {
        $kelas = Kelas::with(['siswa' => function($query) {
            $query->withCount(['hasilSaw as avg_nilai' => function($q) {
                $q->select(DB::raw('AVG(total_nilai)'));
            }]);
        }])->get();
        
        $labels = [];
        $data = [];
        
        foreach ($kelas as $k) {
            $labels[] = $k->nama_kelas;
            $avgNilai = $k->siswa->avg('avg_nilai') ?? 0;
            $data[] = round($avgNilai, 2);
        }
        
        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }
    
    /**
     * Get tingkat kehadiran guru (persentase)
     */
    private function getTingkatKehadiranGuru()
    {
        $totalGuru = Guru::where('status', 'Aktif')->count();
        $hariKerjaBulanIni = $this->getHariKerjaBulanIni();
        
        $totalHarusAbsen = $totalGuru * $hariKerjaBulanIni;
        
        $totalHadirMasuk = AbsensiGuru::whereMonth('tanggal', Carbon::now()->month)
            ->whereYear('tanggal', Carbon::now()->year)
            ->where('jenis', 'Masuk')
            ->distinct('guru_id', 'tanggal')
            ->count();
        
        $persentase = $totalHarusAbsen > 0 
            ? round(($totalHadirMasuk / $totalHarusAbsen) * 100, 2) 
            : 0;
        
        return [
            'total_guru' => $totalGuru,
            'hari_kerja' => $hariKerjaBulanIni,
            'total_hadir' => $totalHadirMasuk,
            'persentase' => $persentase,
        ];
    }
    
    /**
     * Hitung hari kerja dalam bulan ini (exclude weekend)
     */
    private function getHariKerjaBulanIni()
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $today = Carbon::now();
        
        $hariKerja = 0;
        
        for ($date = $startOfMonth->copy(); $date->lte($today); $date->addDay()) {
            if (!$date->isWeekend()) {
                $hariKerja++;
            }
        }
        
        return $hariKerja;
    }
}
