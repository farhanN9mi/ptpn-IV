<?php

namespace App\Filament\Resources\VBarangMasuks\Pages;

use App\Filament\Resources\VBarangMasuks\VBarangMasukResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewVBarangMasuk extends ViewRecord
{
    protected static string $resource = VBarangMasukResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
