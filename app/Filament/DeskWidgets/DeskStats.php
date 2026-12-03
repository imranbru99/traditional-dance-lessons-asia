<?php

namespace App\Filament\DeskWidgets;

use App\Models\CultureEntry;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Music', (string) CultureEntry::query()->count())
                ->description('Traditional Dance Lessons Asia records')
                ->color('primary'),
        ];
    }
}
