<?php

namespace App\Filament\DeskWidgets;

use App\Models\RehatCheck;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Rehat', (string) RehatCheck::query()->count())
                ->description('Rehatabit')
                ->color('primary'),
            Stat::make('Families', (string) CircleMember::query()->count())
                ->description('Sikhism')
                ->color('success'),
        ];
    }
}
