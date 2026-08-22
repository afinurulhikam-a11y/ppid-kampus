<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(255),

                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                Select::make('role')
                    ->label('Peran')
                    ->options([
                        User::PERAN_PETUGAS => 'Petugas - membaca dan membalas permohonan',
                        User::PERAN_ADMIN => 'Admin - berwenang penuh, termasuk menghapus',
                    ])
                    ->default(User::PERAN_PETUGAS)
                    ->required()
                    ->native(false),

                TextInput::make('password')
                    ->label('Kata Sandi')
                    ->password()
                    ->revealable()
                    ->minLength(12)
                    // Wajib saat membuat akun; saat menyunting, dikosongkan
                    // berarti kata sandi lama tetap dipakai.
                    ->required(fn (string $operation) => $operation === 'create')
                    ->dehydrated(fn (?string $state) => filled($state))
                    ->dehydrateStateUsing(fn (string $state) => Hash::make($state))
                    ->helperText('Minimal 12 karakter. Kosongkan saat menyunting bila tidak ingin menggantinya.')
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}
