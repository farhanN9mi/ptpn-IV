<?php

namespace App\Filament\Resources\VBarangMasuks\Schemas;

use App\Models\M_Barang;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VBarangMasukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('tanggal')
                    ->label('Tanggal')
                    ->required()
                    ->default(now()),

                Select::make('barang_id')
                    ->label('Barang')
                    ->options(M_Barang::pluck('nama_barang', 'id'))
                    ->searchable()
                    ->required(),

                TextInput::make('jumlah')
                    ->label('Jumlah')
                    ->numeric()
                    ->minValue(1)
                    ->required(),

                TextInput::make('supplier')
                    ->label('Supplier')
                    ->maxLength(255),

                FileUpload::make('nota')
                    ->label('Nota (Opsional)')
                    ->image()
                    ->directory('nota-masuk')
                    ->nullable(),
            ]);
    }
}
