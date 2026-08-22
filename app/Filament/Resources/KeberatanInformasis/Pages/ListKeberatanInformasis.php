<?php

namespace App\Filament\Resources\KeberatanInformasis\Pages;

use App\Filament\Resources\KeberatanInformasis\KeberatanInformasiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKeberatanInformasis extends ListRecords
{
    protected static string $resource = KeberatanInformasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
