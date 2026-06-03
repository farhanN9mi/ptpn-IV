<?php

namespace App\Filament\Resources\VBarangs\Pages;

use App\Filament\Resources\VBarangs\VBarangResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditVBarang extends EditRecord
{
    protected static string $resource = VBarangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
