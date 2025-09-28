<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Filament\Resources\ServiceResource\RelationManagers;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
 public static function getModelLabel(): string
    {
        return __('خدمة جديدة');
    }

    public static function getPluralModelLabel(): string
    {
        return __('الخدمات');
    }

    public static function getNavigationLabel(): string
    {
        return __('الخدمات');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('المحتوى بالعربي'))
                    ->schema([
                        TextInput::make('name_ar')
                            ->required()
                            ->label(__('اسم الخدمة'))
                            ->columnSpanFull(),
                        TextInput::make('desc_ar')
                            ->label(__('الوصف'))
                            ->required()
                            ->columnSpanFull(),
                    ]),
                Section::make(__('المحتوى بالانجليزي'))
                    ->schema([
                        TextInput::make('name_en')
                            ->required()
                            ->label(__('اسم الخدمة'))
                            ->columnSpanFull(),
                        TextInput::make('desc_en')
                            ->label(__('الوصف'))
                            ->required()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name_'.app()->getLocale())
                ->searchable()
                ->sortable()
                ->columnSpanFull(),
                TextColumn::make('desc_'.app()->getLocale())
                ->searchable()
                ->sortable()
                ->columnSpanFull(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}
