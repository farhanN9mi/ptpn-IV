<?php

namespace App\Filament\Resources\VUsers\Pages;

use App\Filament\Resources\VUsers\VUserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVUsers extends ListRecords
{
    protected static string $resource = VUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
