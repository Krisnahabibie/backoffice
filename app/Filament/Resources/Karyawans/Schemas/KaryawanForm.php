<?php

namespace App\Filament\Resources\Karyawans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class KaryawanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->required()
                    ->maxLength(255),

                Select::make('posisi')
                    ->label('Posisi')
                    ->options([
                        'Owner' => 'Owner',
                        'Kasir' => 'Kasir',
                        'Kepala Produksi' => 'Kepala Produksi',
                        'Karyawan Produksi' => 'Karyawan Produksi',
                    ])
                    ->required()
                    ->native(false),

                TextInput::make('kontak')
                    ->label('Kontak (No. HP/WA)')
                    ->tel()
                    ->maxLength(255),

                Toggle::make('status_aktif')
                    ->label('Aktif')
                    ->default(true)
                    ->helperText('Nonaktifkan jika karyawan sudah tidak bekerja di sini'),
            ]);
    }
}