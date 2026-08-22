<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SetUserRole extends Command
{
    protected $signature = 'ppid:set-role {email} {role : admin atau petugas}';

    protected $description = 'Mengatur peran akun panel admin (admin atau petugas)';

    public function handle(): int
    {
        $role = $this->argument('role');

        if (! in_array($role, [User::PERAN_ADMIN, User::PERAN_PETUGAS], true)) {
            $this->error('Peran harus "admin" atau "petugas".');

            return self::FAILURE;
        }

        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Akun dengan email tersebut tidak ditemukan.');
            $this->line('Buat akun baru dengan: php artisan make:filament-user');

            return self::FAILURE;
        }

        $user->update(['role' => $role]);

        $this->info("Peran {$user->email} sekarang: {$role}");

        if ($role === User::PERAN_PETUGAS) {
            $this->line('Petugas dapat membaca dan membalas permohonan, tetapi tidak dapat');
            $this->line('menghapus data maupun mengelola berita.');
        }

        return self::SUCCESS;
    }
}
