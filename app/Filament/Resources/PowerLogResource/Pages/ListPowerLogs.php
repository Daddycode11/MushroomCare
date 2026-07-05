<?php

namespace App\Filament\Resources\PowerLogResource\Pages;

use App\Filament\Resources\PowerLogResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPowerLogs extends ListRecords
{
    protected static string $resource = PowerLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
