<?php

namespace App\Filament\Resources\PermintaanInformasis\Pages;

use App\Filament\Resources\PermintaanInformasis\PermintaanInformasiResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPermintaanInformasi extends EditRecord
{
    protected static string $resource = PermintaanInformasiResource::class;

    protected static ?string $title = 'Edit Permintaan Informasi';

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
        return 'Permintaan informasi berhasil diperbarui';
    }
}
