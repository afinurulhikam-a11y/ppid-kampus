<?php

namespace App\Filament\Resources\SurveyKepuasans;

use App\Filament\Resources\SurveyKepuasans\Pages;
use App\Filament\Resources\SurveyKepuasans\Pages\CreateSurveyKepuasan;
use App\Filament\Resources\SurveyKepuasans\Pages\EditSurveyKepuasan;
use App\Filament\Resources\SurveyKepuasans\Pages\ListSurveyKepuasans;
use App\Filament\Resources\SurveyKepuasans\Schemas\SurveyKepuasanForm;
use App\Filament\Resources\SurveyKepuasans\Tables\SurveyKepuasansTable;
use App\Models\SurveyKepuasan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SurveyKepuasanResource extends Resource
{
    protected static ?string $model = SurveyKepuasan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Survey Kepuasan';

    protected static ?string $pluralLabel = 'Survey Kepuasan';

    protected static ?int $navigationSort = 4;

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function form(Schema $schema): Schema
    {
        return SurveyKepuasanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SurveyKepuasansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSurveyKepuasans::route('/'),
            'create' => CreateSurveyKepuasan::route('/create'),
            'view' => Pages\ViewSurveyKepuasan::route('/{record}'),
            'edit' => EditSurveyKepuasan::route('/{record}/edit'),
        ];
    }
}
