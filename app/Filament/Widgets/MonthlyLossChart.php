<?php

namespace App\Filament\Widgets;

use App\Models\SaleItem;
use Filament\Widgets\ChartWidget;
use Morilog\Jalali\Jalalian;

class MonthlyLossChart extends ChartWidget
{
    protected static ?string $heading = '📉 ضرر ماهانه (افغانی)';

    protected function getData(): array
    {
        $saleItems = SaleItem::all();

        $lossesByMonth = [];

        foreach ($saleItems as $item) {
            $jalaliDate = Jalalian::fromDateTime($item->created_at);
            $month = $jalaliDate->getMonth();

            if (!isset($lossesByMonth[$month])) {
                $lossesByMonth[$month] = 0;
            }
            $lossesByMonth[$month] += $item->loss;
        }

        $allMonths = [
            1 => 'حمل', 2 => 'ثور', 3 => 'جوزا', 4 => 'سرطان',
            5 => 'اسد', 6 => 'سنبله', 7 => 'میزان', 8 => 'عقرب',
            9 => 'قوس', 10 => 'جدی', 11 => 'دلو', 12 => 'حوت',
        ];

        $labels = [];
        $data = [];

        for ($month = 1; $month <= 12; $month++) {
            $labels[] = $allMonths[$month];
            $data[] = $lossesByMonth[$month] ?? 0;
        }

        // معکوس کردن لیبل‌ها و داده‌ها برای نمایش صحیح روی محور معکوس (صفحه RTL)
        $labels = array_reverse($labels);
        $data = array_reverse($data);

        return [
            'datasets' => [
                [
                    'label' => 'ضرر (AF)',
                    'data' => $data,
                    'borderColor' => '#dc2626', // رنگ قرمز تیره
                    'backgroundColor' => 'rgba(220, 38, 38, 0.2)', // رنگ پس‌زمینه ملایم برای پر کردن زیر خط
                    'fill' => true,
                    'tension' => 0.4, // منحنی نرم
                    'borderWidth' => 4,
                    'pointRadius' => 7,
                    'pointBackgroundColor' => '#b91c1c', // رنگ نقاط تیره‌تر
                    'pointBorderColor' => '#7f1d1d',
                    'pointHoverRadius' => 9,
                    'pointHoverBackgroundColor' => '#dc2626',
                    'pointHoverBorderColor' => '#7f1d1d',
                ],
            ],
            'labels' => $labels,
            'options' => [
                'scales' => [
                    'x' => [
                        'reverse' => true,
                        'grid' => [
                            'display' => false,
                        ],
                        'ticks' => [
                            'color' => '#991b1b',
                            'font' => [
                                'family' => "'Vazirmatn', Tahoma, sans-serif",
                                'size' => 14,
                            ],
                        ],
                    ],
                    'y' => [
                        'beginAtZero' => true,
                        'grid' => [
                            'color' => 'rgba(220, 38, 38, 0.1)',
                            'borderDash' => [5, 5],
                        ],
                        'ticks' => [
                            'color' => '#991b1b',
                            'font' => [
                                'family' => "'Vazirmatn', Tahoma, sans-serif",
                                'size' => 14,
                            ],
                            'callback' => function ($value) {
                                return number_format($value) . ' AF';
                            },
                        ],
                    ],
                ],
                'plugins' => [
                    'legend' => [
                        'labels' => [
                            'color' => '#7f1d1d',
                            'font' => [
                                'family' => "'Vazirmatn', Tahoma, sans-serif",
                                'weight' => 'bold',
                                'size' => 16,
                            ],
                        ],
                    ],
                    'tooltip' => [
                        'enabled' => true,
                        'backgroundColor' => '#b91c1c',
                        'titleFont' => [
                            'family' => "'Vazirmatn', Tahoma, sans-serif",
                            'weight' => 'bold',
                            'size' => 16,
                        ],
                        'bodyFont' => [
                            'family' => "'Vazirmatn', Tahoma, sans-serif",
                            'size' => 14,
                        ],
                        'callbacks' => [
                            'label' => "function(context) {
                                return context.dataset.label + ': ' + context.parsed.y + ' AF';
                            }",
                        ],
                    ],
                ],
                'animation' => [
                    'duration' => 1200,
                    'easing' => 'easeOutQuart',
                ],
                'responsive' => true,
                'maintainAspectRatio' => false,
            ],
        ];
    }

    public function getType(): string
    {
        return 'line';
    }
}
