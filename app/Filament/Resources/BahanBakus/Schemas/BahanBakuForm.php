<?php

namespace App\Filament\Resources\BahanBakus\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BahanBakuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_item')
                    ->label('Nama Item')
                    ->placeholder('mis. Kulit Pangsit, Daging Ayam, Chili Oil, Packaging')
                    ->required()
                    ->maxLength(255),

                Select::make('satuan')
                    ->options([
                        'gram' => 'Gram',
                        'kg' => 'Kilogram',
                        'pcs' => 'Pcs',
                        'liter' => 'Liter',
                        'ml' => 'Mililiter',
                    ])
                    ->required()
                    ->native(false),

                TextInput::make('harga_satuan')
                    ->label('Harga per Satuan')
                    ->numeric()
                    ->prefix('Rp')
                    ->required()
                    ->minValue(0),

                TextInput::make('stok_saat_ini')
                    ->label('Stok Saat Ini')
                    ->numeric()
                    ->required()
                    ->minValue(0),

                TextInput::make('stok_minimum')
                    ->label('Stok Minimum (Ambang Alert)')
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->helperText('Jika stok saat ini turun di bawah angka ini, akan ditandai merah di tabel'),
            ]);
    }
}