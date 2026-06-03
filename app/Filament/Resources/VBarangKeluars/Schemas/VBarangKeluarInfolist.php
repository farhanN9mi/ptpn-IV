<?php

namespace App\Filament\Resources\VBarangKeluars\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class VBarangKeluarInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('tanggal')->label('Tanggal')->date('d/m/Y'),
                TextEntry::make('barang.nama_barang')->label('Barang'),
                TextEntry::make('jumlah')->label('Jumlah'),
                TextEntry::make('tujuan')->label('Tujuan'),
                TextEntry::make('user.nama')->label('Dicatat Oleh'),
            ]);
    }
}
