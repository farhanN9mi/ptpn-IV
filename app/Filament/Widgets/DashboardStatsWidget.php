<?php

namespace App\Filament\Widgets;

use App\Models\M_Barang;
use App\Models\M_BarangKeluar;
use App\Models\M_BarangMasuk;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $isAdmin = auth()->user()?->role === 'admin';

        $totalKopi = M_Barang::where('kategori', 'Kopi')->sum('stok');
        $totalTeh = M_Barang::where('kategori', 'Teh')->sum('stok');

        $masukHariIni = M_BarangMasuk::whereDate('tanggal', today())
            ->when(!$isAdmin, fn ($q) => $q->where('user_id', auth()->id()))
            ->sum('jumlah');

        $keluarHariIni = M_BarangKeluar::whereDate('tanggal', today())
            ->when(!$isAdmin, fn ($q) => $q->where('user_id', auth()->id()))
            ->sum('jumlah');

        return [
            Stat::make('Total Stok Kopi', $totalKopi . ' unit')
                ->description('Semua jenis kopi')
                ->descriptionIcon('heroicon-o-archive-box')
                ->color('warning'),

            Stat::make('Total Stok Teh', $totalTeh . ' unit')
                ->description('Semua jenis teh')
                ->descriptionIcon('heroicon-o-archive-box')
                ->color('success'),

            Stat::make('Barang Masuk Hari Ini', $masukHariIni . ' unit')
                ->description('Total masuk hari ini')
                ->descriptionIcon('heroicon-o-arrow-down-tray')
                ->color('info'),

            Stat::make('Barang Keluar Hari Ini', $keluarHariIni . ' unit')
                ->description('Total keluar hari ini')
                ->descriptionIcon('heroicon-o-arrow-up-tray')
                ->color('danger'),
        ];
    }
}
