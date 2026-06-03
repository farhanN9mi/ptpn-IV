<?php

namespace App\Filament\Resources\VBarangs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class VBarangsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_barang')
                    ->label('Nama Barang')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'Kopi' => 'warning',
                        'Teh' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('stok')
                    ->label('Stok')
                    ->sortable()
                    ->color(fn (int $state) => $state <= 0 ? 'danger' : ($state <= 10 ? 'warning' : 'success')),

                TextColumn::make('satuan')
                    ->label('Satuan'),

                TextColumn::make('harga')
                    ->label('Harga')
                    ->money('IDR')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('kategori')
                    ->label('Kategori')
                    ->options(['Kopi' => 'Kopi', 'Teh' => 'Teh']),
            ])
            ->recordActions([
                ViewAction::make()->label('Lihat'),
                EditAction::make()->label('Edit')
                    ->visible(fn () => auth()->user()?->role === 'admin'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus Terpilih')
                        ->visible(fn () => auth()->user()?->role === 'admin'),
                ]),
            ])
            ->defaultSort('nama_barang');
    }
}
