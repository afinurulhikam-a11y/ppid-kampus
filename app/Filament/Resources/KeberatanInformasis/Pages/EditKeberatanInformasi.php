<?php

namespace App\Filament\Resources\KeberatanInformasis\Pages;

use App\Filament\Resources\KeberatanInformasis\KeberatanInformasiResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKeberatanInformasi extends EditRecord
{
    protected static string $resource = KeberatanInformasiResource::class;

    protected static ?string $title = 'Edit Keberatan Informasi';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Keberatan informasi berhasil diperbarui';
    }
}
