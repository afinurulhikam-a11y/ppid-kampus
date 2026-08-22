<?php

namespace App\Policies;

use App\Models\News;
use App\Models\User;

class NewsPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, News $record): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, News $record): bool
    {
        return $user->isAdmin();
    }

    /**
     * Penghapusan hanya untuk admin: menghapus berita mengubah isi situs publik.
     */
    public function delete(User $user, News $record): bool
    {
        return $user->isAdmin();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, News $record): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, News $record): bool
    {
        return $user->isAdmin();
    }
}
