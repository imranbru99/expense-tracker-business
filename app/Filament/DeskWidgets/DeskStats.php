<?php

namespace App\Filament\DeskWidgets;

use App\Models\BizExpense;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Expenses', (string) BizExpense::query()->count())
                ->description('Bizspend records')
                ->color('primary'),
        ];
    }
}
