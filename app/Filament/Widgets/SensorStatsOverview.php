<?php

namespace App\Filament\Widgets;

use App\Models\DeviceState;
use App\Models\SensorReading;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SensorStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $latest = SensorReading::latest('recorded_at')->first();
        $state = DeviceState::current();

        $temperature = $latest?->temperature ?? 0;
        $humidity = $latest?->humidity ?? 0;

        $isOnline = $latest && $latest->recorded_at->diffInMinutes(now()) < 5;

        return [
            Stat::make('Temperature', number_format($temperature, 1).'°C')
                ->description($temperature > 30 ? 'Above threshold' : 'Within range')
                ->descriptionIcon($temperature > 30 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-check-circle')
                ->color($temperature > 30 ? 'danger' : 'success'),

            Stat::make('Humidity', number_format($humidity, 0).'%')
                ->description($humidity < 70 ? 'Below threshold' : 'Within range')
                ->descriptionIcon($humidity < 70 ? 'heroicon-m-arrow-trending-down' : 'heroicon-m-check-circle')
                ->color($humidity < 70 ? 'warning' : 'success'),

            Stat::make('Fan Status', $state->fan ? 'ON' : 'OFF')
                ->description($state->auto_mode ? 'Auto mode' : 'Manual override')
                ->descriptionIcon('heroicon-m-cog-6-tooth')
                ->color($state->fan ? 'success' : 'gray'),

            Stat::make('System', $isOnline ? 'ONLINE' : 'OFFLINE')
                ->description($latest ? 'Last reading '.$latest->recorded_at->diffForHumans() : 'No data yet')
                ->descriptionIcon('heroicon-m-signal')
                ->color($isOnline ? 'success' : 'danger'),
        ];
    }
}