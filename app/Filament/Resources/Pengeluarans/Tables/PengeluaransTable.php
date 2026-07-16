<?php

namespace App\Filament\Resources\Pengeluarans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PengeluaransTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tanggal')
                                           ->date('d M Y')
                    ->sortable(),

                TextColumn::make('kategori')
                    ->badge()
                                                        ->sortable(),

                TextColumn::make('nominal')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('karyawan.nama')
                    ->label('Dicatat oleh')
                    ->placeholder('—'),

                TextColumn::make('keterangan')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('kategori')
                    ->options([
                        'Bahan Baku' => 'Bahan Baku',
                        'Operasional' => 'Operasional',
                        'Gaji' => 'Gaji',
                        'Sewa' => 'Sewa',
                        'Lain-lain' => 'Lain-lain',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('tanggal', 'desc');
    }
}