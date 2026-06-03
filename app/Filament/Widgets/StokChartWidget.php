<?php

namespace App\Filament\Widgets;

use App\Models\M_Barang;
use Filament\Widgets\ChartWidget;

class StokChartWidget extends ChartWidget
{
    protected ?string $heading = 'Grafik Stok Barang';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $barangs = M_Barang::orderBy('nama_barang')->get();

        return [
            'datasets' => [
                [
                    'label' => 'Stok',
                    'data' => $barangs->pluck('stok')->toArray(),
                    'backgroundColor' => $barangs->map(
                        fn ($b) => $b->kategori === 'Kopi' ? '#f59e0b' : '#10b981'
                    )->toArray(),
                ],
            ],
            'labels' => $barangs->pluck('nama_barang')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
