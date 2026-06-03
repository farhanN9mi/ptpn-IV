<?php

namespace App\Filament\Resources\VBarangMasuks\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class VBarangMasukInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('tanggal')->label('Tanggal')->date('d/m/Y'),
                TextEntry::make('barang.nama_barang')->label('Barang'),
                TextEntry::make('jumlah')->label('Jumlah'),
                TextEntry::make('supplier')->label('Supplier'),
                TextEntry::make('user.nama')->label('Dicatat Oleh'),
                TextEntry::make('nota')
                    ->label('Nota')
                    ->html()
                    ->formatStateUsing(fn ($state) => $state
                        ? '<img src="' . url('/nota/' . basename($state)) . '" style="max-width:400px;max-height:400px;object-fit:contain;" />'
                        : '-'),
            ]);
    }
}
