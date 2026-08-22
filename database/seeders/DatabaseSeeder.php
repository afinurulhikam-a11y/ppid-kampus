<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Membuat satu akun admin awal untuk panel Filament.
     *
     * Kredensialnya dibaca dari environment supaya tidak ada password bawaan
     * yang bocor lewat repository. Jalankan seperti ini:
     *
     *   ADMIN_EMAIL=ppid@polines.ac.id ADMIN_PASSWORD='...' php artisan db:seed
     *
     * Alternatif yang lebih praktis di server: php artisan make:filament-user
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (empty($email) || empty($password)) {
            $this->command->warn('ADMIN_EMAIL dan ADMIN_PASSWORD belum diisi - pembuatan akun admin dilewati.');
            $this->command->line('Buat akun admin dengan: php artisan make:filament-user');

            return;
        }

        if (User::where('email', $email)->exists()) {
            $this->command->info("Akun {$email} sudah ada, tidak dibuat ulang.");

            return;
        }

        User::create([
            'name' => env('ADMIN_NAME', 'Administrator PPID'),
            'email' => $email,
            'password' => Hash::make($password),
        ]);

        $this->command->info("Akun admin {$email} berhasil dibuat.");
    }
}
