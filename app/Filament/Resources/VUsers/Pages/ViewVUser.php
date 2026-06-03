<?php

namespace App\Filament\Resources\VUsers\Pages;

use App\Filament\Resources\VUsers\VUserResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewVUser extends ViewRecord
{
    protected static string $resource = VUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
