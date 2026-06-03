<?php

namespace App\Filament\Resources\VBarangKeluars;

use App\Filament\Resources\VBarangKeluars\Pages\CreateVBarangKeluar;
use App\Filament\Resources\VBarangKeluars\Pages\EditVBarangKeluar;
use App\Filament\Resources\VBarangKeluars\Pages\ListVBarangKeluars;
use App\Filament\Resources\VBarangKeluars\Pages\ViewVBarangKeluar;
use App\Filament\Resources\VBarangKeluars\Schemas\VBarangKeluarForm;
use App\Filament\Resources\VBarangKeluars\Schemas\VBarangKeluarInfolist;
use App\Filament\Resources\VBarangKeluars\Tables\VBarangKeluarsTable;
use App\Models\M_BarangKeluar;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VBarangKeluarResource extends Resource
{
    protected static ?string $model = M_BarangKeluar::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowUpTray;

    protected static ?string $navigationLabel = 'Barang Keluar';

    protected static ?string $modelLabel = 'Barang Keluar';

    protected static ?string $pluralModelLabel = 'Barang Keluar';

    protected static \UnitEnum|string|null $navigationGroup = 'Transaksi';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return VBarangKeluarForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return VBarangKeluarInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VBarangKeluarsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVBarangKeluars::route('/'),
            'create' => CreateVBarangKeluar::route('/create'),
            'view' => ViewVBarangKeluar::route('/{record}'),
            'edit' => EditVBarangKeluar::route('/{record}/edit'),
        ];
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->role === 'admin' || $record->user_id === auth()->id();
    }
}
