<!-- Dashboard -->
<a href="{{ route('dashboard') }}" 
   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-600 transition group {{ request()->routeIs('dashboard') ? 'bg-primary-50 text-primary-600' : '' }}">
    <i class="fas fa-home text-lg w-5 {{ request()->routeIs('dashboard') ? 'text-primary-600' : 'text-gray-400 group-hover:text-primary-600' }}"></i>
    <span class="ml-3 font-medium">Dashboard</span>
</a>

@can('viewAny', App\Models\Guru::class)
<!-- Guru Management -->
<a href="{{ route('guru.index') }}" 
   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-600 transition group {{ request()->routeIs('guru.*') ? 'bg-primary-50 text-primary-600' : '' }}">
    <i class="fas fa-chalkboard-teacher text-lg w-5 {{ request()->routeIs('guru.*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-primary-600' }}"></i>
    <span class="ml-3 font-medium">Data Guru</span>
</a>
@endcan

@can('viewAny', App\Models\Siswa::class)
<!-- Siswa Management -->
<a href="{{ route('siswa.index') }}" 
   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-600 transition group {{ request()->routeIs('siswa.*') ? 'bg-primary-50 text-primary-600' : '' }}">
    <i class="fas fa-user-graduate text-lg w-5 {{ request()->routeIs('siswa.*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-primary-600' }}"></i>
    <span class="ml-3 font-medium">Data Siswa</span>
</a>
@endcan

@can('viewAny', App\Models\Kelas::class)
<!-- Kelas Management -->
<a href="{{ route('kelas.index') }}" 
   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-600 transition group {{ request()->routeIs('kelas.*') ? 'bg-primary-50 text-primary-600' : '' }}">
    <i class="fas fa-door-open text-lg w-5 {{ request()->routeIs('kelas.*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-primary-600' }}"></i>
    <span class="ml-3 font-medium">Data Kelas</span>
</a>
@endcan

@can('viewAny', App\Models\MataPelajaran::class)
<!-- Mata Pelajaran -->
<a href="{{ route('mata-pelajaran.index') }}" 
   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-600 transition group {{ request()->routeIs('mata-pelajaran.*') ? 'bg-primary-50 text-primary-600' : '' }}">
    <i class="fas fa-book text-lg w-5 {{ request()->routeIs('mata-pelajaran.*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-primary-600' }}"></i>
    <span class="ml-3 font-medium">Mata Pelajaran</span>
</a>
@endcan

<!-- Divider -->
<div class="my-4 border-t border-gray-200"></div>

@can('viewAny', App\Models\AbsensiGuru::class)
<!-- Absensi Guru -->
<a href="{{ route('absensi-guru.index') }}" 
   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-600 transition group {{ request()->routeIs('absensi-guru.*') ? 'bg-primary-50 text-primary-600' : '' }}">
    <i class="fas fa-clipboard-check text-lg w-5 {{ request()->routeIs('absensi-guru.*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-primary-600' }}"></i>
    <span class="ml-3 font-medium">Absensi Guru</span>
</a>
@endcan

@can('viewAny', App\Models\QrCode::class)
<!-- QR Code Management -->
<a href="{{ route('qrcode.index') }}" 
   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-600 transition group {{ request()->routeIs('qrcode.*') ? 'bg-primary-50 text-primary-600' : '' }}">
    <i class="fas fa-qrcode text-lg w-5 {{ request()->routeIs('qrcode.*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-primary-600' }}"></i>
    <span class="ml-3 font-medium">QR Code</span>
</a>
@endcan

<!-- Divider -->
<div class="my-4 border-t border-gray-200"></div>

@can('viewAny', App\Models\PenilaianSiswa::class)
<!-- Penilaian Siswa -->
<a href="{{ route('penilaian.index') }}" 
   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-600 transition group {{ request()->routeIs('penilaian.*') ? 'bg-primary-50 text-primary-600' : '' }}">
    <i class="fas fa-star text-lg w-5 {{ request()->routeIs('penilaian.*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-primary-600' }}"></i>
    <span class="ml-3 font-medium">Penilaian Siswa</span>
</a>
@endcan

@can('viewAny', App\Models\Kriteria::class)
<!-- Kriteria SAW -->
<a href="{{ route('kriteria.index') }}" 
   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-600 transition group {{ request()->routeIs('kriteria.*') ? 'bg-primary-50 text-primary-600' : '' }}">
    <i class="fas fa-sliders-h text-lg w-5 {{ request()->routeIs('kriteria.*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-primary-600' }}"></i>
    <span class="ml-3 font-medium">Kriteria Penilaian</span>
</a>
@endcan

@can('calculate', App\Models\HasilSaw::class)
<!-- SAW Calculation -->
<a href="{{ route('saw.calculate') }}" 
   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-600 transition group {{ request()->routeIs('saw.*') ? 'bg-primary-50 text-primary-600' : '' }}">
    <i class="fas fa-calculator text-lg w-5 {{ request()->routeIs('saw.*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-primary-600' }}"></i>
    <span class="ml-3 font-medium">Perhitungan SAW</span>
</a>
@endcan

@can('viewAny', App\Models\HasilSaw::class)
<!-- Hasil SAW / Ranking -->
<a href="{{ route('saw.ranking') }}" 
   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-600 transition group {{ request()->routeIs('saw.ranking') ? 'bg-primary-50 text-primary-600' : '' }}">
    <i class="fas fa-trophy text-lg w-5 {{ request()->routeIs('saw.ranking') ? 'text-primary-600' : 'text-gray-400 group-hover:text-primary-600' }}"></i>
    <span class="ml-3 font-medium">Ranking Siswa</span>
</a>
@endcan

<!-- Divider -->
<div class="my-4 border-t border-gray-200"></div>

@can('create', App\Models\User::class)
<!-- User Management -->
<a href="{{ route('users.index') }}" 
   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-600 transition group {{ request()->routeIs('users.*') ? 'bg-primary-50 text-primary-600' : '' }}">
    <i class="fas fa-users-cog text-lg w-5 {{ request()->routeIs('users.*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-primary-600' }}"></i>
    <span class="ml-3 font-medium">Kelola User</span>
</a>
@endcan

<!-- Activity Logs (Admin Only) -->
@role('admin')
<a href="{{ route('activity-logs.index') }}" 
   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-600 transition group {{ request()->routeIs('activity-logs.*') ? 'bg-primary-50 text-primary-600' : '' }}">
    <i class="fas fa-history text-lg w-5 {{ request()->routeIs('activity-logs.*') ? 'text-primary-600' : 'text-gray-400 group-hover:text-primary-600' }}"></i>
    <span class="ml-3 font-medium">Log Aktivitas</span>
</a>
@endrole
