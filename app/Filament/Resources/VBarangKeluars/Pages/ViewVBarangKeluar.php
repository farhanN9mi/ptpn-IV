<?php

namespace App\Filament\Resources\VBarangKeluars\Pages;

use App\Filament\Resources\VBarangKeluars\VBarangKeluarResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewVBarangKeluar extends ViewRecord
{
    protected static string $resource = VBarangKeluarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
