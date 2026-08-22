<?php

namespace App\Filament\Resources\SurveyKepuasans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SurveyKepuasanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                TextInput::make('instansi')
                    ->maxLength(255),
                Select::make('jenis_layanan')
                    ->required()
                    ->options([
                        'Permohonan Informasi' => 'Permohonan Informasi',
                        'Keberatan Informasi' => 'Keberatan Informasi',
                        'Website PPID' => 'Website PPID',
                        'Konsultasi Langsung' => 'Konsultasi Langsung',
                        'Lainnya' => 'Lainnya',
                    ]),
                
                Select::make('akses_informasi')
                    ->label('Kemudahan Akses Informasi')
                    ->required()
                    ->options([
                        1 => '1 - Sangat Tidak Puas',
                        2 => '2 - Tidak Puas',
                        3 => '3 - Cukup',
                        4 => '4 - Puas',
                        5 => '5 - Sangat Puas',
                    ]),
                Select::make('kecepatan_pelayanan')
                    ->label('Kecepatan Pelayanan')
                    ->required()
                    ->options([
                        1 => '1 - Sangat Tidak Puas',
                        2 => '2 - Tidak Puas',
                        3 => '3 - Cukup',
                        4 => '4 - Puas',
                        5 => '5 - Sangat Puas',
                    ]),
                Select::make('kejelasan_informasi')
                    ->label('Kejelasan Informasi')
                    ->required()
                    ->options([
                        1 => '1 - Sangat Tidak Puas',
                        2 => '2 - Tidak Puas',
                        3 => '3 - Cukup',
                        4 => '4 - Puas',
                        5 => '5 - Sangat Puas',
                    ]),
                Select::make('sikap_petugas')
                    ->label('Sikap dan Keramahan Petugas')
                    ->required()
                    ->options([
                        1 => '1 - Sangat Tidak Puas',
                        2 => '2 - Tidak Puas',
                        3 => '3 - Cukup',
                        4 => '4 - Puas',
                        5 => '5 - Sangat Puas',
                    ]),
                Select::make('prosedur_pelayanan')
                    ->label('Kemudahan Prosedur')
                    ->required()
                    ->options([
                        1 => '1 - Sangat Tidak Puas',
                        2 => '2 - Tidak Puas',
                        3 => '3 - Cukup',
                        4 => '4 - Puas',
                        5 => '5 - Sangat Puas',
                    ]),
                Select::make('sarana_prasarana')
                    ->label('Kualitas Sarana Prasarana')
                    ->required()
                    ->options([
                        1 => '1 - Sangat Tidak Puas',
                        2 => '2 - Tidak Puas',
                        3 => '3 - Cukup',
                        4 => '4 - Puas',
                        5 => '5 - Sangat Puas',
                    ]),
                
                Textarea::make('saran')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('kritik')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
