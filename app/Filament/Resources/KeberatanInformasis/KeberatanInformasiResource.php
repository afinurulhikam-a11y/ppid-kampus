<?php

namespace App\Filament\Resources\KeberatanInformasis;

use App\Filament\Resources\KeberatanInformasis\Pages\CreateKeberatanInformasi;
use App\Filament\Resources\KeberatanInformasis\Pages\EditKeberatanInformasi;
use App\Filament\Resources\KeberatanInformasis\Pages\ListKeberatanInformasis;
use App\Filament\Resources\KeberatanInformasis\Schemas\KeberatanInformasiForm;
use App\Filament\Resources\KeberatanInformasis\Tables\KeberatanInformasisTable;
use App\Models\KeberatanInformasi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KeberatanInformasiResource extends Resource
{
    protected static ?string $model = KeberatanInformasi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Keberatan Informasi';

    protected static ?string $modelLabel = 'Keberatan Informasi';

    protected static ?string $pluralModelLabel = 'Keberatan Informasi';

    protected static ?int $navigationSort = 3;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::whereNull('admin_reply')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $count = static::getModel()::whereNull('admin_reply')->count();
        return $count > 0 ? 'danger' : 'success';
    }

    public static function form(Schema $schema): Schema
    {
        return KeberatanInformasiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KeberatanInformasisTable::configure($table);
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
            'index' => ListKeberatanInformasis::route('/'),
            'edit' => EditKeberatanInformasi::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
