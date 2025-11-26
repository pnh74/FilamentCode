<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class QrCodeScansChart extends ChartWidget
{
    protected static ?string $heading = 'QR Code Scans (Last 7 Days)';

    protected function getData(): array
    {
        $data = \Flowframe\Trend\Trend::model(\App\Models\QrCodeScan::class)
            ->dateColumn('scanned_at')
            ->between(
                start: now()->subDays(7),
                end: now(),
            )
            ->perDay()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Scans',
                    'data' => $data->map(fn (\Flowframe\Trend\TrendValue $value) => $value->aggregate),
                ],
            ],
            'labels' => $data->map(fn (\Flowframe\Trend\TrendValue $value) => $value->date),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
