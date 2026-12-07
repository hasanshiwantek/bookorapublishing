<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\DashboardStatsOverview;
use App\Filament\Widgets\RecentInvoices;
use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Widgets\CustomAccountWidget;

class Dashboard extends BaseDashboard
{
    protected function getWidgets(): array
    {
        return [
            CustomAccountWidget::class,

            DashboardStatsOverview::class,

            RecentInvoices::class,
        ];
    }
}