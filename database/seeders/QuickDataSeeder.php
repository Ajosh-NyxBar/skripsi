<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\MataPelajaran;
use Illuminate\Support\Facades\Hash;

class QuickDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Mata Pelajaran
        $mapels = [
            ['nama' => 'Matematika', 'kode' => 'MTK'],
            ['nama' => 'Bahasa Indonesia', 'kode' => 'BIND'],
            ['nama' => 'Bahasa Inggris', 'kode' => 'BING'],
            ['nama' => 'IPA', 'kode' => 'IPA'],
            ['nama' => 'IPS', 'kode' => 'IPS'],
        ];

        foreach ($mapels as $mapel) {
            MataPelajaran::firstOrCreate(
                ['kode_mapel' => $mapel['kode']],
                ['nama_mapel' => $mapel['nama'], 'kode_mapel' => $mapel['kode']]
            );
        }

        // Create Kelas
        $kelasData = [
            ['nama_kelas' => '7A', 'tingkat' => 7],
            ['nama_kelas' => '7B', 'tingkat' => 7],
            ['nama_kelas' => '8A', 'tingkat' => 8],
            ['nama_kelas' => '8B', 'tingkat' => 8],
            ['nama_kelas' => '9A', 'tingkat' => 9],
            ['nama_kelas' => '9B', 'tingkat' => 9],
        ];

        foreach ($kelasData as $data) {
            Kelas::firstOrCreate(['nama_kelas' => $data['nama_kelas']], $data);
        }

        // Create sample Guru with Users
        $guruRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'guru']);
        
        for ($i = 1; $i <= 5; $i++) {
            // Create user for guru
            $user = \App\Models\User::firstOrCreate(
                ['email' => 'demoguru' . $i . '@smpn4.sch.id'],
                [
                    'name' => 'Guru Demo ' . $i,
                    'email' => 'demoguru' . $i . '@smpn4.sch.id',
                    'password' => Hash::make('guru123'),
                    'email_verified_at' => now(),
                ]
            );
            
            if (!$user->hasRole('guru')) {
                $user->assignRole('guru');
            }
            
            Guru::firstOrCreate(
                ['nip' => '19900101' . str_pad($i, 3, '0', STR_PAD_LEFT)],
                [
                    'user_id' => $user->id,
                    'nama' => 'Guru Demo ' . $i,
                    'nip' => '19900101' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'no_hp' => '08123456789' . $i,
                    'jenis_kelamin' => $i % 2 == 0 ? 'P' : 'L',
                    'tempat_lahir' => 'Purwakarta',
                    'tanggal_lahir' => now()->subYears(30)->subMonths(rand(1, 11)),
                    'alamat' => 'Jl. Contoh No. ' . $i,
                    'status' => 'aktif',
                ]
            );
        }

        // Create sample Siswa
        $kelas = Kelas::all();
        
        foreach ($kelas as $k) {
            for ($i = 1; $i <= 10; $i++) {
                $nis = substr($k->nama_kelas, 0, 1) . str_pad($i, 4, '0', STR_PAD_LEFT);
                
                Siswa::firstOrCreate(
                    ['nis' => $nis],
                    [
                        'nis' => $nis,
                        'nisn' => '000' . rand(1000000, 9999999),
                        'nama' => 'Siswa ' . $k->nama_kelas . ' - ' . $i,
                        'jenis_kelamin' => $i % 2 == 0 ? 'P' : 'L',
                        'tempat_lahir' => 'Purwakarta',
                        'tanggal_lahir' => now()->subYears(13)->subMonths(rand(1, 11)),
                        'alamat' => 'Jl. Siswa No. ' . $i,
                        'kelas_id' => $k->id,
                        'nama_orangtua' => 'Orangtua Siswa ' . $i,
                        'no_hp_orangtua' => '081234567' . str_pad($i, 3, '0', STR_PAD_LEFT),
                        'status' => 'aktif',
                    ]
                );
            }
        }

        $this->command->info('✅ Sample data created successfully!');
        $this->command->info('  - ' . MataPelajaran::count() . ' Mata Pelajaran');
        $this->command->info('  - ' . Kelas::count() . ' Kelas');
        $this->command->info('  - ' . Guru::count() . ' Guru');
        $this->command->info('  - ' . Siswa::count() . ' Siswa');
    }
}
