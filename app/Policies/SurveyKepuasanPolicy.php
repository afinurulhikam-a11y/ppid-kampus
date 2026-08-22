<?php

namespace App\Policies;

use App\Models\SurveyKepuasan;
use App\Models\User;

class SurveyKepuasanPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, SurveyKepuasan $record): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, SurveyKepuasan $record): bool
    {
        return $user->isAdmin();
    }

    /**
     * Penghapusan hanya untuk admin: menghapus jawaban survey membiaskan statistik layanan.
     */
    public function delete(User $user, SurveyKepuasan $record): bool
    {
        return $user->isAdmin();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, SurveyKepuasan $record): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, SurveyKepuasan $record): bool
    {
        return $user->isAdmin();
    }
}
