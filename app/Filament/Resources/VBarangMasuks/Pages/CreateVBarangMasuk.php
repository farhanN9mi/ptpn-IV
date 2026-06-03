<?php

namespace App\Filament\Resources\VBarangMasuks\Pages;

use App\Filament\Resources\VBarangMasuks\VBarangMasukResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVBarangMasuk extends CreateRecord
{
    protected static string $resource = VBarangMasukResource::class;

    protected function getCreateFormAction(): \Filament\Actions\Action
    {
        return parent::getCreateFormAction()->label('Tambah');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
