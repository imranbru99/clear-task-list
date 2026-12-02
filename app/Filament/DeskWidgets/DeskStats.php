<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClearTask;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Clear', (string) ClearTask::query()->count())
                ->description('Clearlist records')
                ->color('primary'),
        ];
    }
}
