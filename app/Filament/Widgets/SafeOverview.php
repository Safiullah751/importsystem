<?php

namespace App\Filament\Widgets;

use App\Models\Withdraw;
use App\Models\Safe;
use App\Models\SaleItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class SafeOverview extends BaseWidget
{
    protected function getCards(): array
    {
        $todayIncome = Safe::sum('today');
        $totalBalance = Safe::sum('total');

        $todayProfit = SaleItem::whereDate('created_at', today())->sum('profit');
        $totalwithdraw = Withdraw::whereDate('created_at', today())->sum('amount');

        return [

            Card::make('💰 موجودی صندوق', number_format($totalBalance) . ' افغانی')
                ->description('موجودی کل صندوق')
                ->descriptionIcon('bi-safe')
                ->color($totalBalance > 0 ? 'success' : 'danger'),

            Card::make('📆 فروشات امروز', number_format($todayIncome) . ' افغانی')
                ->description('مجموع مبالغ ثبت شده در امروز')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color($todayIncome > 0 ? 'success' : 'danger'),

            
            Card::make('📈 فایده امروز', number_format($todayProfit) . ' افغانی')
                ->description('جمع فایده امروز از فروشات')
                ->descriptionIcon('heroicon-o-chart-bar')
                ->color($todayProfit > 0 ? 'success' : 'danger'),
                   
                Card::make('📉 مصارف امروز', number_format($totalwithdraw) . ' افغانی')
                ->description('مجموع مصارف ثبت شده امروز')
                ->descriptionIcon('heroicon-o-arrow-trending-down')
                ->color('danger'),
            
        ];
    }
}
