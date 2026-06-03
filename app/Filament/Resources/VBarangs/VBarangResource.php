<?php

namespace App\Filament\Resources\VBarangs;

use App\Filament\Resources\VBarangs\Pages\CreateVBarang;
use App\Filament\Resources\VBarangs\Pages\EditVBarang;
use App\Filament\Resources\VBarangs\Pages\ListVBarangs;
use App\Filament\Resources\VBarangs\Pages\ViewVBarang;
use App\Filament\Resources\VBarangs\Schemas\VBarangForm;
use App\Filament\Resources\VBarangs\Schemas\VBarangInfolist;
use App\Filament\Resources\VBarangs\Tables\VBarangsTable;
use App\Models\M_Barang;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VBarangResource extends Resource
{
    protected static ?string $model = M_Barang::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;

    protected static ?string $navigationLabel = 'Data Barang';

    public static function getNavigationLabel(): string
    {
        return auth()->user()?->role === 'admin' ? 'Data Barang' : 'Lihat Stok';
    }

    protected static ?string $modelLabel = 'Barang';

    protected static ?string $pluralModelLabel = 'Data Barang';

    protected static \UnitEnum|string|null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'nama_barang';

    public static function form(Schema $schema): Schema
    {
        return VBarangForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return VBarangInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VBarangsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVBarangs::route('/'),
            'create' => CreateVBarang::route('/create'),
            'view' => ViewVBarang::route('/{record}'),
            'edit' => EditVBarang::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->role === 'admin';
    }
}
