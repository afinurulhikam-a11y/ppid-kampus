<?php

namespace App\Filament\Resources\PermintaanInformasis;

use App\Filament\Resources\PermintaanInformasis\Pages\CreatePermintaanInformasi;
use App\Filament\Resources\PermintaanInformasis\Pages\EditPermintaanInformasi;
use App\Filament\Resources\PermintaanInformasis\Pages\ListPermintaanInformasis;
use App\Filament\Resources\PermintaanInformasis\Schemas\PermintaanInformasiForm;
use App\Filament\Resources\PermintaanInformasis\Tables\PermintaanInformasisTable;
use App\Models\PermintaanInformasi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PermintaanInformasiResource extends Resource
{
    protected static ?string $model = PermintaanInformasi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Permintaan Informasi';

    protected static ?string $modelLabel = 'Permintaan Informasi';

    protected static ?string $pluralModelLabel = 'Permintaan Informasi';

    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::whereNull('admin_reply')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $count = static::getModel()::whereNull('admin_reply')->count();
        return $count > 0 ? 'warning' : 'success';
    }

    public static function form(Schema $schema): Schema
    {
        return PermintaanInformasiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PermintaanInformasisTable::configure($table);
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
            'index' => ListPermintaanInformasis::route('/'),
            'edit' => EditPermintaanInformasi::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
