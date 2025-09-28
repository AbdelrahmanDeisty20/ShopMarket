<?php

namespace App\Filament\Widgets;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Product;
use App\Models\Questison;
use App\Models\Service;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget

{
    protected int|string|array $columnSpan =12; // ياخد نص الشاشة
    protected static ?int $sort = 1; // الأول

    protected function getStats(): array
    {
        // حساب المبيعات بالـ EGP
        $totalSales = Cart::with('products')->get()->sum(function ($cart) {
            return $cart->products->sum(function ($product) {
                return $product->price * $product->pivot->quantity;
            });
        });

        return [
            Stat::make(__('الطلبات'), Cart::withCount('products')->get()->sum('products_count'))
                ->description(__('إجمالي عدد الطلبات'))
                ->icon('heroicon-o-shopping-cart')
                ->color('info'),

            Stat::make(__('المبيعات الإجمالية'), 'EGP ' . number_format($totalSales, 2))
                ->description(__('إجمالي المبيعات بالجنيه المصري'))
                ->icon('heroicon-o-currency-dollar')
                ->color('success'),

            Stat::make(__('عدد المنتجات'), Product::count())
                ->description(__('إجمالي المنتجات'))
                ->icon('heroicon-o-cube')
                ->color('success'),

            Stat::make(__('عدد التصنيفات'), Category::count())
                ->description(__('التصنيفات النشطة'))
                ->icon('heroicon-o-rectangle-stack')
                ->color('warning'),

            Stat::make(__('عدد المستخدمين'), User::count())
                ->description(__('إجمالي المستخدمين'))
                ->icon('heroicon-o-users')
                ->color('primary'),

            Stat::make(__('الأسئلة الشائعة'), Questison::count())
                ->description(__('إجمالي الأسئلة'))
                ->icon('heroicon-o-question-mark-circle')
                ->color('purple'),

            Stat::make(__('رسائل التواصل'), Contact::count())
                ->description(__('إجمالي الرسائل'))
                ->icon('heroicon-o-envelope')
                ->color('rose'),

            Stat::make(__('عدد الخدمات'), Service::count())
                ->description(__('الخدمات المتوفرة'))
                ->icon('heroicon-o-briefcase')
                ->color('teal'),
        ];
    }
}
