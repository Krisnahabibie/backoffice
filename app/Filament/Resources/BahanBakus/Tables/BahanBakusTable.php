<?php

namespace App\Filament\Resources\BahanBakus\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;

class BahanBakusTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_item')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('satuan')
                    ->sortable(),

                TextColumn::make('harga_satuan')
                    ->label('Harga Satuan')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('stok_saat_ini')
                    ->label('Stok Saat Ini')
                    ->badge()
                    ->color(fn ($record) => $record->stok_menipis ? 'danger' : 'success')
                    ->sortable(),

                TextColumn::make('stok_minimum')
                    ->label('Stok Minimum')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('stok_menipis')
                    ->label('Stok Menipis Saja')
                    ->query(fn ($query) => $query->whereColumn('stok_saat_ini', '<=', 'stok_minimum')),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('nama_item');
    }
}