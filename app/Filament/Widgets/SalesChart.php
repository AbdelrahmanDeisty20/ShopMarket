<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class SalesChart extends ChartWidget
{
    protected static ?string $heading = 'إحصائيات المبيعات (EGP)';
    protected static ?int $sort = 2; // يخليها بعد SalesChart
    protected int|string|array $columnSpan = 6; // عشان يبقى نص العرض

    protected function getData(): array
    {
        // حساب إجمالي المبيعات من cart + cart_product + products
        $sales = DB::table('carts')
            ->join('product_cart', 'carts.id', '=', 'product_cart.cart_id')
            ->join('products', 'product_cart.product_id', '=', 'products.id')
            ->selectRaw('MONTH(carts.created_at) as month, SUM(products.price * product_cart.quantity) as total')
            ->whereYear('carts.created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        // نجهز الشهور
        $months = range(1, 12);
        $labels = array_map(fn($m) => date("F", mktime(0, 0, 0, $m, 1)), $months);

        // البيانات لكل شهر
        $data = [];
        foreach ($months as $m) {
            $data[] = $sales[$m] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'إجمالي المبيعات بالجنيه المصري',
                    'data' => $data,
                    'borderColor' => '#36A2EB',
                    'backgroundColor' => 'rgba(54, 162, 235, 0.2)',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
