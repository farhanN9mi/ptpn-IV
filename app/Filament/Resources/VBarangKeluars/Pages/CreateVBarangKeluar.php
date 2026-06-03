<?php

namespace App\Filament\Resources\VBarangKeluars\Pages;

use App\Filament\Resources\VBarangKeluars\VBarangKeluarResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVBarangKeluar extends CreateRecord
{
    protected static string $resource = VBarangKeluarResource::class;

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
