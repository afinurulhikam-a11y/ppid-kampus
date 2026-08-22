<?php

namespace App\Filament\Resources\SurveyKepuasans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SurveyKepuasansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('nama')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                TextColumn::make('email')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('jenis_layanan')
                    ->badge()
                    ->searchable(),
                TextColumn::make('average_rating')
                    ->label('Rata-rata')
                    ->sortable()
                    ->badge()
                    ->color(fn ($state) => match(true) {
                        $state >= 4.5 => 'success',
                        $state >= 3.5 => 'warning',
                        default => 'danger',
                    }),
                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('jenis_layanan')
                    ->options([
                        'Permohonan Informasi' => 'Permohonan Informasi',
                        'Keberatan Informasi' => 'Keberatan Informasi',
                        'Website PPID' => 'Website PPID',
                        'Konsultasi Langsung' => 'Konsultasi Langsung',
                        'Lainnya' => 'Lainnya',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
