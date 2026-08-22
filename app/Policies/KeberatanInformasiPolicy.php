<?php

namespace App\Policies;

use App\Models\KeberatanInformasi;
use App\Models\User;

class KeberatanInformasiPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, KeberatanInformasi $record): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, KeberatanInformasi $record): bool
    {
        return true;
    }

    /**
     * Penghapusan hanya untuk admin: keberatan warga adalah catatan resmi yang tidak boleh hilang tanpa keputusan admin.
     */
    public function delete(User $user, KeberatanInformasi $record): bool
    {
        return $user->isAdmin();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, KeberatanInformasi $record): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, KeberatanInformasi $record): bool
    {
        return $user->isAdmin();
    }
}
