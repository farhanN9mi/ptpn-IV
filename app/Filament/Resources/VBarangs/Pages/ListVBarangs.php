<?php

namespace App\Filament\Resources\VBarangs\Pages;

use App\Filament\Resources\VBarangs\VBarangResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVBarangs extends ListRecords
{
    protected static string $resource = VBarangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Barang')
                ->visible(fn () => auth()->user()?->role === 'admin'),
        ];
    }
}
