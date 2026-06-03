<?php

namespace App\Filament\Resources\VUsers;

use App\Filament\Resources\VUsers\Pages\CreateVUser;
use App\Filament\Resources\VUsers\Pages\EditVUser;
use App\Filament\Resources\VUsers\Pages\ListVUsers;
use App\Filament\Resources\VUsers\Pages\ViewVUser;
use App\Filament\Resources\VUsers\Schemas\VUserForm;
use App\Filament\Resources\VUsers\Schemas\VUserInfolist;
use App\Filament\Resources\VUsers\Tables\VUsersTable;
use App\Models\M_User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VUserResource extends Resource
{
    protected static ?string $model = M_User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $navigationLabel = 'Manajemen User';

    protected static ?string $modelLabel = 'User';

    protected static ?string $pluralModelLabel = 'Manajemen User';

    protected static \UnitEnum|string|null $navigationGroup = 'Pengaturan';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function canAccess(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function form(Schema $schema): Schema
    {
        return VUserForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return VUserInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VUsersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVUsers::route('/'),
            'create' => CreateVUser::route('/create'),
            'view' => ViewVUser::route('/{record}'),
            'edit' => EditVUser::route('/{record}/edit'),
        ];
    }
}
