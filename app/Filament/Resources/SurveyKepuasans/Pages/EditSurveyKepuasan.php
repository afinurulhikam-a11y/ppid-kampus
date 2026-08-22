<?php

namespace App\Filament\Resources\SurveyKepuasans\Pages;

use App\Filament\Resources\SurveyKepuasans\SurveyKepuasanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSurveyKepuasan extends EditRecord
{
    protected static string $resource = SurveyKepuasanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
