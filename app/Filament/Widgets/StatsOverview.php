<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total QR Codes', \App\Models\QrCode::count()),
            Stat::make('Total Scans', \App\Models\QrCodeScan::count()),
            Stat::make('Scans Today', \App\Models\QrCodeScan::whereDate('scanned_at', today())->count()),
        ];
    }
}
