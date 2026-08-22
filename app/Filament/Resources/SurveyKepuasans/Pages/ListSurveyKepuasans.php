<?php

namespace App\Filament\Resources\SurveyKepuasans\Pages;

use App\Filament\Resources\SurveyKepuasans\SurveyKepuasanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSurveyKepuasans extends ListRecords
{
    protected static string $resource = SurveyKepuasanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
