<?php

namespace App\Filament\Resources\VBarangs\Pages;

use App\Filament\Resources\VBarangs\VBarangResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewVBarang extends ViewRecord
{
    protected static string $resource = VBarangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
