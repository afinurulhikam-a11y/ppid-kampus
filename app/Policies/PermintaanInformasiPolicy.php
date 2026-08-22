<?php

namespace App\Policies;

use App\Models\PermintaanInformasi;
use App\Models\User;

class PermintaanInformasiPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, PermintaanInformasi $record): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, PermintaanInformasi $record): bool
    {
        return true;
    }

    /**
     * Penghapusan hanya untuk admin: permohonan warga adalah catatan resmi yang tidak boleh hilang tanpa keputusan admin.
     */
    public function delete(User $user, PermintaanInformasi $record): bool
    {
        return $user->isAdmin();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, PermintaanInformasi $record): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, PermintaanInformasi $record): bool
    {
        return $user->isAdmin();
    }
}
