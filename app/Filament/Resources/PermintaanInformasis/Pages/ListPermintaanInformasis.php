<?php

namespace App\Filament\Resources\PermintaanInformasis\Pages;

use App\Filament\Resources\PermintaanInformasis\PermintaanInformasiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPermintaanInformasis extends ListRecords
{
    protected static string $resource = PermintaanInformasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
