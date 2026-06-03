<?php

namespace App\Filament\Resources\VBarangMasuks\Pages;

use App\Filament\Resources\VBarangMasuks\VBarangMasukResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVBarangMasuks extends ListRecords
{
    protected static string $resource = VBarangMasukResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
