<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\DashboardStatsWidget;
use App\Filament\Widgets\StokChartWidget;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?int $navigationSort = 1;

    public function getWidgets(): array
    {
        if (auth()->user()?->role === 'admin') {
            return [DashboardStatsWidget::class, StokChartWidget::class];
        }

        return [DashboardStatsWidget::class];
    }
}
