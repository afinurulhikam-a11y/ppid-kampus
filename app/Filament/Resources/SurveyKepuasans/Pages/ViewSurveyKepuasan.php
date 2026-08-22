<?php

namespace App\Filament\Resources\SurveyKepuasans\Pages;

use App\Filament\Resources\SurveyKepuasans\SurveyKepuasanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSurveyKepuasan extends ViewRecord
{
    protected static string $resource = SurveyKepuasanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
