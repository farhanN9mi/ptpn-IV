<?php

namespace App\Filament\Resources\VBarangMasuks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class VBarangMasuksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('barang.nama_barang')
                    ->label('Nama Barang')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('barang.kategori')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'Kopi' => 'warning',
                        'Teh' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('jumlah')
                    ->label('Jumlah')
                    ->sortable(),

                TextColumn::make('supplier')
                    ->label('Supplier')
                    ->searchable(),

                TextColumn::make('user.nama')
                    ->label('Dicatat Oleh'),

                TextColumn::make('nota')
                    ->label('Nota')
                    ->html()
                    ->formatStateUsing(fn ($state) => $state
                        ? '<img src="' . url('/nota/' . basename($state)) . '" style="height:48px;object-fit:contain;" />'
                        : '-'),
            ])
            ->filters([
                SelectFilter::make('barang.kategori')
                    ->label('Kategori')
                    ->relationship('barang', 'kategori')
                    ->options(['Kopi' => 'Kopi', 'Teh' => 'Teh']),

                Filter::make('tanggal_hari_ini')
                    ->label('Hari Ini')
                    ->query(fn (Builder $query) => $query->whereDate('tanggal', today())),
            ])
            ->recordActions([
                ViewAction::make()->label('Lihat'),
                EditAction::make()->label('Edit'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Hapus Terpilih')
                        ->visible(fn () => auth()->user()?->role === 'admin'),
                ]),
            ])
            ->defaultSort('tanggal', 'desc');
    }
}
