<?php

namespace App\Filament\Resources\VUsers\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class VUserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nama')->label('Nama Lengkap'),
                TextEntry::make('username')->label('Username'),
                TextEntry::make('role')->label('Role')->badge()
                    ->color(fn (string $state) => $state === 'admin' ? 'danger' : 'info'),
            ]);
    }
}
