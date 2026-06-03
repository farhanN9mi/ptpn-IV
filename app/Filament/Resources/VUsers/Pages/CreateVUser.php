<?php

namespace App\Filament\Resources\VUsers\Pages;

use App\Filament\Resources\VUsers\VUserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVUser extends CreateRecord
{
    protected static string $resource = VUserResource::class;

    protected function getCreateFormAction(): \Filament\Actions\Action
    {
        return parent::getCreateFormAction()->label('Tambah');
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
