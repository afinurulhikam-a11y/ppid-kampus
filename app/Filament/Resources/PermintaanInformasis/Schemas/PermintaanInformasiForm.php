<?php

namespace App\Filament\Resources\PermintaanInformasis\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PermintaanInformasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('rincian_informasi')
                    ->label('Rincian Informasi')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),
                
                Textarea::make('tujuan')
                    ->label('Tujuan/Keperluan')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),

                TextInput::make('nama')
                    ->label('Nama Lengkap')
                    ->required(),
                
                TextInput::make('nik')
                    ->label('NIK/KTP')
                    ->required()
                    ->maxLength(16),
                
                Textarea::make('alamat')
                    ->label('Alamat')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                
                TextInput::make('telepon')
                    ->label('Telepon')
                    ->tel()
                    ->required(),
                
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required(),
                
                TextInput::make('nama_lembaga')
                    ->label('Nama Lembaga'),
                
                TextInput::make('jabatan_pemohon')
                    ->label('Jabatan Pemohon'),
                
                Select::make('pengguna_informasi')
                    ->label('Pengguna Informasi')
                    ->required()
                    ->options([
                        'perorangan' => 'Perorangan',
                        'lembaga' => 'Lembaga',
                    ]),

                Select::make('cara_memperoleh')
                    ->label('Cara Memperoleh')
                    ->required()
                    ->options([
                        'langsung' => 'Langsung',
                        'email' => 'Email',
                        'fax' => 'Fax',
                        'via_pos' => 'Via Pos',
                    ]),
                
                Select::make('format_informasi')
                    ->label('Format Informasi')
                    ->required()
                    ->options([
                        'tercetak' => 'Tercetak',
                        'terekam' => 'Terekam',
                    ]),
                
                Select::make('status')
                    ->label('Status')
                    ->required()
                    ->options([
                        'pending' => 'Pending',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                        'ditolak' => 'Ditolak',
                    ])
                    ->default('pending'),
                
                Textarea::make('admin_reply')
                    ->label('Balasan untuk Pemohon')
                    ->helperText('Balasan ini akan dikirim ke email pemohon dan dapat dilihat di halaman tracking')
                    ->rows(5)
                    ->columnSpanFull(),
                
                Textarea::make('catatan_admin')
                    ->label('Catatan Internal Admin')
                    ->helperText('Catatan internal (tidak terlihat oleh pemohon)')
                    ->rows(3)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}
