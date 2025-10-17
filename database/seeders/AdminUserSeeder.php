<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles if not exists
        $roles = ['admin', 'kepala_sekolah', 'guru', 'tata_usaha'];
        
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // Create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@smpn4.sch.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'), // Password: admin123
                'email_verified_at' => now(),
            ]
        );

        // Assign admin role
        if (!$admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        // Create kepala sekolah user
        $kepsek = User::firstOrCreate(
            ['email' => 'kepsek@smpn4.sch.id'],
            [
                'name' => 'Kepala Sekolah',
                'password' => Hash::make('kepsek123'),
                'email_verified_at' => now(),
            ]
        );

        if (!$kepsek->hasRole('kepala_sekolah')) {
            $kepsek->assignRole('kepala_sekolah');
        }

        // Create guru user
        $guru = User::firstOrCreate(
            ['email' => 'guru@smpn4.sch.id'],
            [
                'name' => 'Guru Demo',
                'password' => Hash::make('guru123'),
                'email_verified_at' => now(),
            ]
        );

        if (!$guru->hasRole('guru')) {
            $guru->assignRole('guru');
        }

        // Create tata usaha user
        $tu = User::firstOrCreate(
            ['email' => 'tu@smpn4.sch.id'],
            [
                'name' => 'Tata Usaha',
                'password' => Hash::make('tu123'),
                'email_verified_at' => now(),
            ]
        );

        if (!$tu->hasRole('tata_usaha')) {
            $tu->assignRole('tata_usaha');
        }

        $this->command->info('✅ Demo users created successfully!');
        $this->command->info('');
        $this->command->info('Login credentials:');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('Admin:');
        $this->command->info('  Email: admin@smpn4.sch.id');
        $this->command->info('  Password: admin123');
        $this->command->info('');
        $this->command->info('Kepala Sekolah:');
        $this->command->info('  Email: kepsek@smpn4.sch.id');
        $this->command->info('  Password: kepsek123');
        $this->command->info('');
        $this->command->info('Guru:');
        $this->command->info('  Email: guru@smpn4.sch.id');
        $this->command->info('  Password: guru123');
        $this->command->info('');
        $this->command->info('Tata Usaha:');
        $this->command->info('  Email: tu@smpn4.sch.id');
        $this->command->info('  Password: tu123');
    }
}
