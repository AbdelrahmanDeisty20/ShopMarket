<?php

namespace App\Filament\Widgets;

use App\Models\Cart;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;

class LastOrders extends BaseWidget
{
    protected static ?string $heading = 'آخر 5 طلبات';


    protected static ?int $sort = 5; // بعد الرسوم البيانية
    protected int|string|array $columnSpan = 12; // عشان يبقى نص العرض

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->query(
                Cart::with('products')->latest()->limit(5) // نجيب آخر 5
            )
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label(__('رقم الطل')),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('اسم العميل')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الطلب')
                    ->dateTime('d/m/Y H:i'),

                Tables\Columns\TextColumn::make('products_count')
                    ->label('عدد المنتجات')
                    ->counts('products'),
            ]);
    }
}
