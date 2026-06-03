<?php

namespace App\Filament\Resources\VBarangs\Pages;

use App\Filament\Resources\VBarangs\VBarangResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVBarang extends CreateRecord
{
    protected static string $resource = VBarangResource::class;

    protected function getCreateFormAction(): \Filament\Actions\Action
    {
        return parent::getCreateFormAction()->label('Tambah');
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
