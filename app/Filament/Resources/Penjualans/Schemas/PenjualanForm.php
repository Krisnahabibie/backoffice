<?php

namespace App\Filament\Resources\Penjualans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PenjualanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('tanggal')
                    ->required()
                    ->default(now())
                    ->native(false),

                TextInput::make('jumlah_porsi_terjual')
                    ->label('Jumlah Porsi Terjual')
                    ->numeric()
                    ->required()
                    ->minValue(0),

                TextInput::make('total_pemasukan')
                    ->label('Total Pemasukan')
                    ->numeric()
                    ->prefix('Rp')
                    ->required()
                    ->minValue(0),

                Select::make('karyawan_id')
                    ->label('Dicatat oleh')
                    ->relationship('karyawan', 'nama')
                    ->searchable()
                    ->preload(),

                Textarea::make('catatan')
                    ->columnSpanFull(),
            ]);
    }
}