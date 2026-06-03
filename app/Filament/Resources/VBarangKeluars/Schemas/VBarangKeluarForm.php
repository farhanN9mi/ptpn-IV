<?php

namespace App\Filament\Resources\VBarangKeluars\Schemas;

use App\Models\M_Barang;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class VBarangKeluarForm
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
                    ->options(function () {
                        return M_Barang::where('stok', '>', 0)
                            ->get()
                            ->mapWithKeys(fn ($b) => [$b->id => "{$b->nama_barang} (Stok: {$b->stok} {$b->satuan})"])
                            ->toArray();
                    })
                    ->searchable()
                    ->required()
                    ->live(),

                TextInput::make('jumlah')
                    ->label('Jumlah')
                    ->numeric()
                    ->minValue(1)
                    ->required()
                    ->rules([
                        fn (Get $get) => function (string $attribute, $value, $fail) use ($get) {
                            $barang = M_Barang::find($get('barang_id'));
                            if ($barang && $value > $barang->stok) {
                                $fail("Stok tidak mencukupi. Stok tersedia: {$barang->stok} {$barang->satuan}.");
                            }
                        },
                    ]),

                TextInput::make('tujuan')
                    ->label('Tujuan')
                    ->maxLength(255),
            ]);
    }
}
