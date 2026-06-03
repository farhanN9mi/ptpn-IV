<?php

namespace App\Filament\Resources\VBarangMasuks\Pages;

use App\Filament\Resources\VBarangMasuks\VBarangMasukResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditVBarangMasuk extends EditRecord
{
    protected static string $resource = VBarangMasukResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
