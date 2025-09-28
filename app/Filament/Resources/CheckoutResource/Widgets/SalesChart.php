<?php

namespace App\Filament\Resources\CheckoutResource\Widgets;

use Filament\Widgets\ChartWidget;

class SalesChart extends ChartWidget
{
    protected static ?string $heading = 'Chart';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'عدد الطلبات',
                    'data' => [10, 20, 30, 25, 15, 40, 60, 70, 50, 30, 20, 10],
                    'backgroundColor' => '#3b82f6',
                ],
            ],
            'labels' => [
                'يناير', 'فبراير', 'مارس', 'إبريل', 'مايو', 'يونيو',
                'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
