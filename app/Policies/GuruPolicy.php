<?php

namespace App\Policies;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class GuruPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Admin, Kepala Sekolah, dan Tata Usaha bisa lihat semua
        return $user->hasAnyRole(['admin', 'kepala_sekolah', 'tata_usaha']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Guru $guru): bool
    {
        // Admin, Kepala Sekolah, Tata Usaha bisa lihat
        // Guru bisa lihat data sendiri
        if ($user->hasAnyRole(['admin', 'kepala_sekolah', 'tata_usaha'])) {
            return true;
        }
        
        // Guru bisa lihat data sendiri (jika punya relasi ke user)
        return $user->hasRole('guru');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Hanya Admin dan Tata Usaha yang bisa tambah guru
        return $user->hasAnyRole(['admin', 'tata_usaha']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Guru $guru): bool
    {
        // Admin dan Tata Usaha bisa update semua
        return $user->hasAnyRole(['admin', 'tata_usaha']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Guru $guru): bool
    {
        // Hanya Admin yang bisa delete
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Guru $guru): bool
    {
        // Hanya Admin yang bisa restore
        return $user->hasRole('admin');
    }
    
    /**
     * Determine whether the user can export guru.
     */
    public function export(User $user): bool
    {
        // Admin, Kepala Sekolah, Tata Usaha bisa export
        return $user->hasAnyRole(['admin', 'kepala_sekolah', 'tata_usaha']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Guru $guru): bool
    {
        return false;
    }
}
