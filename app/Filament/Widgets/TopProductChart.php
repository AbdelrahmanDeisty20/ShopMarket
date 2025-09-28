<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class TopProductChart extends ChartWidget
{
    protected static ?string $heading = 'المنتجات الأكثر مبيعًا';
    protected int|string|array $columnSpan = 6; // عشان يبقى نص العرض

    protected static ?int $sort = 3; // يخليها بعد SalesChart


    protected function getData(): array
    {
        $locale = app()->getLocale();
        $nameColumn = "products.name_" . $locale;

        $topProducts = DB::table('product_cart')
            ->join('products', 'product_cart.product_id', '=', 'products.id')
            ->select(DB::raw("$nameColumn as name"), DB::raw('SUM(product_cart.quantity) as total'))
            ->groupBy('products.id', DB::raw($nameColumn))
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $labels = $topProducts->pluck('name')->toArray();
        $data   = $topProducts->pluck('total')->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'إجمالي الكمية المباعة',
                    'data' => $data,
                    'backgroundColor' => array_fill(0, count($data), '#FF68B4'), // زهري ثابت
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
