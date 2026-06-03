<?php

namespace App\Filament\Resources\VBarangMasuks;

use App\Filament\Resources\VBarangMasuks\Pages\CreateVBarangMasuk;
use App\Filament\Resources\VBarangMasuks\Pages\EditVBarangMasuk;
use App\Filament\Resources\VBarangMasuks\Pages\ListVBarangMasuks;
use App\Filament\Resources\VBarangMasuks\Pages\ViewVBarangMasuk;
use App\Filament\Resources\VBarangMasuks\Schemas\VBarangMasukForm;
use App\Filament\Resources\VBarangMasuks\Schemas\VBarangMasukInfolist;
use App\Filament\Resources\VBarangMasuks\Tables\VBarangMasuksTable;
use App\Models\M_BarangMasuk;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VBarangMasukResource extends Resource
{
    protected static ?string $model = M_BarangMasuk::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowDownTray;

    protected static ?string $navigationLabel = 'Barang Masuk';

    protected static ?string $modelLabel = 'Barang Masuk';

    protected static ?string $pluralModelLabel = 'Barang Masuk';

    protected static \UnitEnum|string|null $navigationGroup = 'Transaksi';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return VBarangMasukForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return VBarangMasukInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VBarangMasuksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVBarangMasuks::route('/'),
            'create' => CreateVBarangMasuk::route('/create'),
            'view' => ViewVBarangMasuk::route('/{record}'),
            'edit' => EditVBarangMasuk::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();

        if (auth()->user()?->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }

        return $query;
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
