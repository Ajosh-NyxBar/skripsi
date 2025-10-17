<?php

namespace App\Services;

use App\Models\Siswa;
use App\Models\PenilaianSiswa;
use App\Models\HasilSaw;
use App\Models\Kriteria;
use Illuminate\Support\Facades\DB;

/**
 * SAW (Simple Additive Weighting) Service
 * K52-K53: Business logic untuk perhitungan SAW dengan validasi
 */
class SAWService
{
    /**
     * K52-K53: Calculate SAW for ranking siswa
     */
    public function calculateSAW(string $semester, string $tahunAjaran, ?int $kelasId = null): array
    {
        // K53: Validasi input
        if (empty($semester) || empty($tahunAjaran)) {
            throw new \InvalidArgumentException('Semester dan tahun ajaran harus diisi.');
        }

        // Get active criteria
        $kriterias = Kriteria::where('status', 'Aktif')->get();

        if ($kriterias->isEmpty()) {
            throw new \Exception('Tidak ada kriteria aktif untuk perhitungan SAW.');
        }

        // K53: Validate total bobot = 100
        $totalBobot = $kriterias->sum('bobot');
        if (abs($totalBobot - 100) > 0.01) {
            throw new \Exception("Total bobot kriteria harus 100. Saat ini: {$totalBobot}");
        }

        // Get siswa data
        $query = Siswa::where('status', 'Aktif');
        if ($kelasId) {
            $query->where('kelas_id', $kelasId);
        }
        $siswaList = $query->get();

        if ($siswaList->isEmpty()) {
            throw new \Exception('Tidak ada siswa aktif untuk dihitung.');
        }

        $hasil = [];
        $matriksKeputusan = [];
        $matriksNormalisasi = [];

        // K52: Step 1 - Build decision matrix
        foreach ($siswaList as $siswa) {
            $matriksKeputusan[$siswa->id] = [];
            
            foreach ($kriterias as $kriteria) {
                // Get nilai for this kriteria
                $penilaian = PenilaianSiswa::where('siswa_id', $siswa->id)
                    ->where('kriteria_id', $kriteria->id)
                    ->where('semester', $semester)
                    ->where('tahun_ajaran', $tahunAjaran)
                    ->first();

                // K53: Validate nilai range
                $nilai = $penilaian ? $penilaian->nilai : 0;
                if ($nilai < 0 || $nilai > 100) {
                    throw new \Exception("Nilai untuk siswa {$siswa->nama} pada kriteria {$kriteria->nama_kriteria} tidak valid: {$nilai}");
                }

                $matriksKeputusan[$siswa->id][$kriteria->id] = $nilai;
            }
        }

        // K52: Step 2 - Normalize matrix
        foreach ($kriterias as $kriteria) {
            $nilaiKriteria = array_column(array_map(function($siswaData) use ($kriteria) {
                return $siswaData[$kriteria->id];
            }, $matriksKeputusan), 0);

            // Find max and min for this kriteria
            $max = max($nilaiKriteria);
            $min = min($nilaiKriteria);

            foreach ($siswaList as $siswa) {
                $nilai = $matriksKeputusan[$siswa->id][$kriteria->id];
                
                // Normalize based on kriteria type
                if ($kriteria->tipe === 'Benefit') {
                    // Benefit: semakin besar semakin baik
                    $normalized = $max > 0 ? ($nilai / $max) : 0;
                } else {
                    // Cost: semakin kecil semakin baik
                    $normalized = $nilai > 0 ? ($min / $nilai) : 0;
                }

                $matriksNormalisasi[$siswa->id][$kriteria->id] = $normalized;
            }
        }

        // K52: Step 3 - Calculate preference value (SAW score)
        foreach ($siswaList as $siswa) {
            $totalNilai = 0;
            $detail = [];

            foreach ($kriterias as $kriteria) {
                $normalized = $matriksNormalisasi[$siswa->id][$kriteria->id];
                $bobot = $kriteria->bobot / 100; // Convert percentage to decimal
                $contribution = $normalized * $bobot;
                
                $totalNilai += $contribution;

                $detail[] = [
                    'kriteria' => $kriteria->nama_kriteria,
                    'nilai_asli' => $matriksKeputusan[$siswa->id][$kriteria->id],
                    'nilai_normalisasi' => round($normalized, 4),
                    'bobot' => $kriteria->bobot,
                    'kontribusi' => round($contribution, 4),
                ];
            }

            $hasil[] = [
                'siswa_id' => $siswa->id,
                'siswa_nama' => $siswa->nama,
                'total_nilai' => round($totalNilai, 4),
                'detail' => $detail,
            ];
        }

        // K52: Sort by total nilai (descending)
        usort($hasil, function($a, $b) {
            return $b['total_nilai'] <=> $a['total_nilai'];
        });

        // K52: Assign ranking
        foreach ($hasil as $index => &$item) {
            $item['peringkat'] = $index + 1;
        }

        // K33: Log calculation
        ActivityLogService::log('calculate', 'saw', 'calculate_ranking',
            "SAW calculation for {$semester} {$tahunAjaran}",
            null,
            [
                'semester' => $semester,
                'tahun_ajaran' => $tahunAjaran,
                'total_siswa' => count($hasil),
                'kelas_id' => $kelasId,
            ]
        );

        return $hasil;
    }

    /**
     * K39-K40: Save SAW results to database
     */
    public function saveResults(array $hasilSAW, string $semester, string $tahunAjaran): void
    {
        DB::beginTransaction();
        
        try {
            foreach ($hasilSAW as $hasil) {
                // K39: Upsert - update if exists, create if not
                HasilSaw::updateOrCreate(
                    [
                        'siswa_id' => $hasil['siswa_id'],
                        'semester' => $semester,
                        'tahun_ajaran' => $tahunAjaran,
                    ],
                    [
                        'total_nilai' => $hasil['total_nilai'],
                        'peringkat' => $hasil['peringkat'],
                        'detail_perhitungan' => json_encode($hasil['detail']), // K69: Documentation
                        'tanggal_hitung' => now(),
                        'calculated_by' => auth()->id(),
                    ]
                );
            }

            DB::commit();

            // K33: Log save results
            ActivityLogService::log('create', 'saw', 'save_results',
                "SAW results saved for {$semester} {$tahunAjaran}",
                null,
                ['total_records' => count($hasilSAW)]
            );

        } catch (\Exception $e) {
            DB::rollBack();
            
            // K31: Error handling
            ActivityLogService::log('error', 'saw', 'save_results_failed',
                "Failed to save SAW results: {$e->getMessage()}",
                null, null, 'high');
            
            throw $e;
        }
    }

    /**
     * Get saved SAW results
     */
    public function getResults(string $semester, string $tahunAjaran, ?int $kelasId = null)
    {
        $query = HasilSaw::with('siswa.kelas')
            ->where('semester', $semester)
            ->where('tahun_ajaran', $tahunAjaran)
            ->orderBy('peringkat', 'asc');

        if ($kelasId) {
            $query->whereHas('siswa', function($q) use ($kelasId) {
                $q->where('kelas_id', $kelasId);
            });
        }

        return $query->get();
    }

    /**
     * Get top performers (K52: Business logic)
     */
    public function getTopPerformers(string $semester, string $tahunAjaran, int $limit = 10)
    {
        return HasilSaw::with('siswa')
            ->where('semester', $semester)
            ->where('tahun_ajaran', $tahunAjaran)
            ->orderBy('peringkat', 'asc')
            ->limit($limit)
            ->get();
    }
}
