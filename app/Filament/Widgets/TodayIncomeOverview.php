<?php

namespace App\Filament\Widgets;

use App\Models\Safe;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class TodayIncomeOverview extends BaseWidget
{
    protected function getCards(): array
    {
        $todayIncome = Safe::whereDate('created_at', today())->sum('today');

        return [
            Card::make('📆 فروشات امروز', number_format($todayIncome) . ' اف')
                ->description('مجموع مبالغ ثبت شده امروز')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color($todayIncome > 0 ? 'success' : 'danger'), 
        ];
    }
}
