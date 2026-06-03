<?php

namespace App\Filament\Resources\VBarangs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class VBarangInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nama_barang')->label('Nama Barang'),
                TextEntry::make('kategori')->label('Kategori'),
                TextEntry::make('stok')->label('Stok'),
                TextEntry::make('satuan')->label('Satuan'),
                TextEntry::make('harga')->label('Harga')->money('IDR'),
            ]);
    }
}
