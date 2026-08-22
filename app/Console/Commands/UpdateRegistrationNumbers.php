<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PermintaanInformasi;
use App\Models\KeberatanInformasi;

class UpdateRegistrationNumbers extends Command
{
    protected $signature = 'ppid:update-registration-numbers';
    protected $description = 'Update registration numbers for old records';

    public function handle()
    {
        $this->info('Updating registration numbers for Permintaan Informasi...');
        
        $permintaanCount = 0;
        PermintaanInformasi::whereNull('nomor_registrasi')
            ->orWhere('nomor_registrasi', '')
            ->get()
            ->each(function ($record) use (&$permintaanCount) {
                $record->nomor_registrasi = PermintaanInformasi::generateNomorRegistrasi();
                $record->save();
                $permintaanCount++;
                $this->line("Updated: {$record->nama} - {$record->nomor_registrasi}");
            });

        $this->info("Updated {$permintaanCount} Permintaan Informasi records.");

        $this->info('Updating registration numbers for Keberatan Informasi...');
        
        $keberatanCount = 0;
        KeberatanInformasi::whereNull('nomor_registrasi')
            ->orWhere('nomor_registrasi', '')
            ->get()
            ->each(function ($record) use (&$keberatanCount) {
                $record->nomor_registrasi = KeberatanInformasi::generateNomorRegistrasi();
                $record->save();
                $keberatanCount++;
                $this->line("Updated: {$record->nama} - {$record->nomor_registrasi}");
            });

        $this->info("Updated {$keberatanCount} Keberatan Informasi records.");
        $this->info('Done!');

        return 0;
    }
}
