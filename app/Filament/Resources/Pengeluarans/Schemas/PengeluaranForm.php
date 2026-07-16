<?php

namespace App\Filament\Resources\Pengeluarans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PengeluaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('tanggal')
                    ->required()
                    ->default(now())
                    ->native(false),

                Select::make('kategori')
                    ->options([
                        'Bahan Baku' => 'Bahan Baku',
                        'Operasional' => 'Operasional',
                        'Gaji' => 'Gaji',
                        'Sewa' => 'Sewa',
                        'Lain-lain' => 'Lain-lain',
                    ])
                    ->required()
                    ->native(false),

                TextInput::make('nominal')
                    ->numeric()
                    ->prefix('Rp')
                    ->required()
                    ->minValue(0),

                Select::make('karyawan_id')
                    ->label('Dicatat oleh')
                    ->relationship('karyawan', 'nama')
                    ->searchable()
                    ->preload(),

                Textarea::make('keterangan')
                    ->columnSpanFull(),
            ]);
    }
}