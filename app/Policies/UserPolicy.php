<?php

namespace App\Policies;

use App\Models\User;

/**
 * Pengelolaan akun sepenuhnya milik admin. Petugas tidak boleh melihat daftar
 * akun, apalagi menaikkan perannya sendiri menjadi admin.
 */
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, User $record): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, User $record): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, User $record): bool
    {
        // Menghapus akun sendiri akan mengunci diri sendiri di luar panel.
        return $user->isAdmin() && $user->id !== $record->id;
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin();
    }
}
