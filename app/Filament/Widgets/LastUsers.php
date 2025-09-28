<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;

class  LastUsers extends BaseWidget
{
    protected static ?string $heading = 'آخر 5 مستخدمين';

    protected int|string|array $columnSpan = 12; // نص العرض

    protected static ?int $sort = 6; // ييجي بعد آخر 5 طلبات

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->query(
                User::latest()->limit(5) // آخر 5 مستخدمين
            )
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID'),

                Tables\Columns\TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('البريد الإلكتروني'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ التسجيل')
                    ->dateTime('d/m/Y H:i'),
            ]);
    }
}
