<?php

namespace App\Filament\Resources\KeberatanInformasis\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class KeberatanInformasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nomor_registrasi')
                    ->label('Nomor Registrasi')
                    ->required(),
                
                TextInput::make('nomor_pendaftaran')
                    ->label('Nomor Pendaftaran'),
                
                Textarea::make('tujuan_penggunaan')
                    ->label('Tujuan Penggunaan')
                    ->rows(3)
                    ->columnSpanFull(),
                
                TextInput::make('nama')
                    ->label('Nama Pemohon')
                    ->required(),
                
                Textarea::make('alamat')
                    ->label('Alamat')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                
                TextInput::make('pekerjaan')
                    ->label('Pekerjaan')
                    ->required(),
                
                TextInput::make('telepon')
                    ->label('Telepon')
                    ->tel()
                    ->required(),
                
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->helperText('Dipakai pemohon untuk membuka halaman tracking'),
                
                TextInput::make('nama_kuasa')
                    ->label('Nama Kuasa'),
                
                Textarea::make('alamat_kuasa')
                    ->label('Alamat Kuasa')
                    ->rows(3)
                    ->columnSpanFull(),
                
                TextInput::make('telepon_kuasa')
                    ->label('Telepon Kuasa')
                    ->tel(),
                
                CheckboxList::make('alasan')
                    ->label('Alasan Keberatan')
                    ->required()
                    ->options([
                        'permohonan_ditolak' => 'Permohonan Informasi di tolak',
                        'informasi_berkala_tidak_disediakan' => 'Informasi berkala tidak disediakan',
                        'permintaan_tidak_ditanggapi' => 'Permintaan informasi tidak ditanggapi',
                        'permintaan_ditanggapi_tidak_sebagaimana' => 'Permintaan informasi ditanggapi tidak sebagaimana yang diminta',
                        'permintaan_tidak_dipenuhi' => 'Permintaan informasi tidak dipenuhi',
                        'biaya_tidak_wajar' => 'Biaya yang dikenakan tidak wajar',
                        'informasi_melebihi_waktu' => 'Informasi disampaikan melebihi jangka waktu yang ditentukan',
                    ])
                    ->columnSpanFull(),
                
                DateTimePicker::make('tanggal_tanggapan')
                    ->label('Tanggal Tanggapan')
                    ->required()
                    ->seconds(false)
                    ->displayFormat('d/m/Y H:i'),
                
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                        'ditolak' => 'Ditolak',
                    ])
                    ->default('pending')
                    ->required(),
                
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
