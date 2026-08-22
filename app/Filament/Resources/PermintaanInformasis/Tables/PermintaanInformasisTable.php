<?php

namespace App\Filament\Resources\PermintaanInformasis\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PermintaanInformasisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nomor_registrasi')
                    ->label('No. Registrasi')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Nomor registrasi disalin!')
                    ->weight('bold')
                    ->color('primary'),
                
                TextColumn::make('nama')
                    ->label('Nama Pemohon')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Nama disalin!'),
                
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Email disalin!'),
                
                TextColumn::make('telepon')
                    ->label('Telepon')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Nomor telepon disalin!'),
                
                TextColumn::make('pengguna_informasi')
                    ->label('Tipe Pemohon')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'perorangan' => 'info',
                        'lembaga' => 'warning',
                    }),
                
                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'primary' => 'diproses',
                        'success' => 'selesai',
                        'danger' => 'ditolak',
                    ]),
                
                TextColumn::make('created_at')
                    ->label('Tanggal Kirim')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                
                TextColumn::make('replied_at')
                    ->label('Tanggal Balasan')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->placeholder('-')
                    ->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                        'ditolak' => 'Ditolak',
                    ]),
                
                SelectFilter::make('pengguna_informasi')
                    ->label('Tipe Pemohon')
                    ->options([
                        'perorangan' => 'Perorangan',
                        'lembaga' => 'Lembaga',
                    ]),
                
                SelectFilter::make('cara_memperoleh')
                    ->label('Cara Memperoleh')
                    ->options([
                        'langsung' => 'Langsung',
                        'email' => 'Email',
                        'fax' => 'Fax',
                        'via_pos' => 'Via Pos',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
