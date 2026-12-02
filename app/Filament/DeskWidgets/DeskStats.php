<?php

namespace App\Filament\DeskWidgets;

use App\Models\MineTask;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Mine', (string) MineTask::query()->count())
                ->description('Myday records')
                ->color('primary'),
        ];
    }
}
