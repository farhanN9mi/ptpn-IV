<?php

namespace App\Filament\Resources\VBarangKeluars\Pages;

use App\Filament\Resources\VBarangKeluars\VBarangKeluarResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditVBarangKeluar extends EditRecord
{
    protected static string $resource = VBarangKeluarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
