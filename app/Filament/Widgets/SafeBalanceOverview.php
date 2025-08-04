<?php

namespace App\Filament\Widgets;

use App\Models\Safe;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class SafeBalanceOverview extends BaseWidget
{
    protected function getCards(): array
    {
        // جمع کل موجودی از ستون total
        $totalBalance = Safe::sum('total');

        return [
            Card::make('💰 موجودی صندوق', number_format($totalBalance) . ' AF')
                ->description('مجموع مبالغ موجود در صندوق')
                ->descriptionIcon('heroicon-o-currency-dollar')
                ->color('success'), // رنگ سبز
        ];
    }
}
