<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;

class InitialDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Roles
        $adminRole = Role::create(['name' => 'admin']);
        $kepalaSekolahRole = Role::create(['name' => 'kepala_sekolah']);
        $guruRole = Role::create(['name' => 'guru']);
        $tataUsahaRole = Role::create(['name' => 'tata_usaha']);

        // Create Admin User
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@smpn4.sch.id',
            'password' => Hash::make('Admin123!'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        // Create Kepala Sekolah User
        $kepsek = User::create([
            'name' => 'Kepala Sekolah',
            'email' => 'kepsek@smpn4.sch.id',
            'password' => Hash::make('Kepsek123!'),
            'email_verified_at' => now(),
        ]);
        $kepsek->assignRole('kepala_sekolah');

        // Create Guru User
        $guru = User::create([
            'name' => 'Guru Demo',
            'email' => 'guru@smpn4.sch.id',
            'password' => Hash::make('Guru123!'),
            'email_verified_at' => now(),
        ]);
        $guru->assignRole('guru');

        // Create Tata Usaha User
        $tu = User::create([
            'name' => 'Tata Usaha',
            'email' => 'tu@smpn4.sch.id',
            'password' => Hash::make('TataUsaha123!'),
            'email_verified_at' => now(),
        ]);
        $tu->assignRole('tata_usaha');

        $this->command->info('✅ Users created successfully!');
        $this->command->info('');
        $this->command->info('Login Credentials:');
        $this->command->info('═══════════════════════════════════════════════');
        $this->command->info('Admin:');
        $this->command->info('  Email: admin@smpn4.sch.id');
        $this->command->info('  Password: Admin123!');
        $this->command->info('');
        $this->command->info('Kepala Sekolah:');
        $this->command->info('  Email: kepsek@smpn4.sch.id');
        $this->command->info('  Password: Kepsek123!');
        $this->command->info('');
        $this->command->info('Guru:');
        $this->command->info('  Email: guru@smpn4.sch.id');
        $this->command->info('  Password: Guru123!');
        $this->command->info('');
        $this->command->info('Tata Usaha:');
        $this->command->info('  Email: tu@smpn4.sch.id');
        $this->command->info('  Password: TataUsaha123!');
        $this->command->info('═══════════════════════════════════════════════');
    }
}
