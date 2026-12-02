<?php

namespace App\Filament\DeskWidgets;

use App\Models\SharedFile;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Shares', (string) SharedFile::query()->count())
                ->description('Teamshare records')
                ->color('primary'),
        ];
    }
}
