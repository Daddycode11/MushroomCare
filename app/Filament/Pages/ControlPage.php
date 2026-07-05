<?php

namespace App\Filament\Pages;

use App\Models\DeviceState;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ControlPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static ?string $navigationLabel = 'Control Page';

    protected static ?string $title = 'Control Page — Manual Override';

    protected static string $view = 'filament.pages.control-page';

    public DeviceState $state;

    public function mount(): void
    {
        $this->state = DeviceState::current();
    }

    public function toggleFan(): void
    {
        $this->guardManualOverride();
        $this->state->update(['fan' => ! $this->state->fan]);
        $this->state->refresh();
    }

    public function toggleHumidifier(): void
    {
        $this->guardManualOverride();
        $this->state->update(['humidifier' => ! $this->state->humidifier]);
        $this->state->refresh();
    }

    public function toggleBuzzer(): void
    {
        $this->guardManualOverride();
        $this->state->update(['buzzer' => ! $this->state->buzzer]);
        $this->state->refresh();
    }

    public function toggleAutoMode(): void
    {
        $this->state->update(['auto_mode' => ! $this->state->auto_mode]);
        $this->state->refresh();

        Notification::make()
            ->title($this->state->auto_mode ? 'Auto mode enabled' : 'Auto mode disabled — manual override active')
            ->icon($this->state->auto_mode ? 'heroicon-o-check-circle' : 'heroicon-o-exclamation-triangle')
            ->color($this->state->auto_mode ? 'success' : 'warning')
            ->send();
    }

    protected function guardManualOverride(): void
    {
        if ($this->state->auto_mode) {
            Notification::make()
                ->title('Disable auto mode first')
                ->body('Manual controls only apply while auto mode is off.')
                ->warning()
                ->send();

            $this->halt();
        }
    }
}