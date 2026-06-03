<?php

namespace App\Filament\Resources\VBarangKeluars\Pages;

use App\Filament\Resources\VBarangKeluars\VBarangKeluarResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVBarangKeluars extends ListRecords
{
    protected static string $resource = VBarangKeluarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
