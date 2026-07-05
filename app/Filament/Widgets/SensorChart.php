<?php

namespace App\Filament\Widgets;

use App\Models\SensorReading;
use Filament\Widgets\ChartWidget;

class SensorChart extends ChartWidget
{
    protected static ?string $heading = 'Real-Time Monitoring';

    protected static ?int $sort = 2;

    protected static ?string $pollingInterval = '5s';

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $readings = SensorReading::latest('recorded_at')->limit(12)->get()->reverse();

        return [
            'datasets' => [
                [
                    'label' => 'Temperature (°C)',
                    'data' => $readings->pluck('temperature')->toArray(),
                    'borderColor' => '#C9A648',
                    'backgroundColor' => 'rgba(201, 166, 72, 0.1)',
                    'tension' => 0.35,
                ],
                [
                    'label' => 'Humidity (%)',
                    'data' => $readings->pluck('humidity')->toArray(),
                    'borderColor' => '#3D5A45',
                    'backgroundColor' => 'rgba(61, 90, 69, 0.1)',
                    'tension' => 0.35,
                ],
            ],
            'labels' => $readings->pluck('recorded_at')
                ->map(fn ($t) => $t->format('H:i'))
                ->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}