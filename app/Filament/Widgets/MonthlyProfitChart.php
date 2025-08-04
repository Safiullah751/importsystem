<?php

namespace App\Filament\Widgets;

use App\Models\SaleItem;
use Filament\Widgets\ChartWidget;
use Morilog\Jalali\Jalalian;

class MonthlyProfitChart extends ChartWidget
{
    protected static ?string $heading = '📈 فایده ماهانه (افغانی)';

    protected function getData(): array
    {
        $saleItems = SaleItem::all();

        $profitsByMonth = [];

        foreach ($saleItems as $item) {
            $jalaliDate = Jalalian::fromDateTime($item->created_at);
            $month = $jalaliDate->getMonth();

            if (!isset($profitsByMonth[$month])) {
                $profitsByMonth[$month] = 0;
            }
            $profitsByMonth[$month] += $item->profit;
        }

        $allMonths = [
            1 => 'حمل',
            2 => 'ثور',
            3 => 'جوزا',
            4 => 'سرطان',
            5 => 'اسد',
            6 => 'سنبله',
            7 => 'میزان',
            8 => 'عقرب',
            9 => 'قوس',
            10 => 'جدی',
            11 => 'دلو',
            12 => 'حوت',
        ];

        $labels = [];
        $data = [];

        for ($month = 1; $month <= 12; $month++) {
            $labels[] = $allMonths[$month];
            $data[] = $profitsByMonth[$month] ?? 0;
        }

        // معکوس کردن لیبل‌ها و داده‌ها برای نمایش درست در حالت RTL
        $labels = array_reverse($labels);
        $data = array_reverse($data);

        // تعیین بیشترین مقدار محور Y
        $maxValue = max($data);
        if ($maxValue == 0) {
            $maxValue = 1000; // وقتی هیچ داده‌ای نیست
        } else {
            $maxValue = ceil($maxValue * 1.1); // کمی بالاتر از حداکثر
        }

        return [
            'datasets' => [
                [
                    'label' => 'فایده (AF)',
                    'data' => $data,
                    'backgroundColor' => function ($context) {
                        $colors = [
                            'rgba(16, 185, 129, 0.4)',
                            'rgba(16, 185, 129, 0.6)',
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(16, 185, 129, 1)',
                        ];
                        $value = $context->dataset->data[$context->dataIndex] ?? 0;
                        if ($value > 0) {
                            return $colors[min(floor($value / 1000), 3)] ?? $colors[0];
                        }
                        return 'rgba(16, 185, 129, 0.3)';
                    },
                    'borderRadius' => 8,
                    'barPercentage' => 0.7,
                    'borderColor' => '#059669',
                    'borderWidth' => 2,
                    'hoverBackgroundColor' => '#047857',
                    'hoverBorderColor' => '#065f46',
                ],
            ],
            'labels' => $labels,
            'options' => [
                'scales' => [
                    'x' => [
                        'reverse' => true,
                        'grid' => ['display' => false],
                        'ticks' => [
                            'color' => '#065f46',
                            'font' => [
                                'family' => "'Vazirmatn', Tahoma, sans-serif",
                                'size' => 14,
                            ],
                        ],
                    ],
                    'y' => [
                        'beginAtZero' => true,
                        'suggestedMax' => $maxValue, // محور Y همیشه خوش‌فرم
                        'grid' => [
                            'color' => 'rgba(0,0,0,0.05)',
                            'borderDash' => [5, 5],
                        ],
                        'ticks' => [
                            'color' => '#065f46',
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
                            'color' => '#065f46',
                            'font' => [
                                'family' => "'Vazirmatn', Tahoma, sans-serif",
                                'weight' => 'bold',
                                'size' => 16,
                            ],
                        ],
                    ],
                    'tooltip' => [
                        'enabled' => true,
                        'backgroundColor' => '#059669',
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
                    'duration' => 1000,
                    'easing' => 'easeOutQuart',
                ],
                'responsive' => true,
                'maintainAspectRatio' => false,
            ],
        ];
    }

    public function getType(): string
    {
        return 'bar';
    }
}
