<?php

namespace App\Filament\DeskWidgets;

use App\Models\Sit;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Sits', (string) Sit::query()->count())
                ->description('Stillminute records')
                ->color('primary'),
        ];
    }
}
