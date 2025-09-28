<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Dom\Text;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getModelLabel(): string
    {
        return __('منتج جديد');
    }

    public static function getPluralModelLabel(): string
    {
        return __('المنتجات');
    }

    public static function getNavigationLabel(): string
    {
        return __('المنتجات');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('المحتوى بالعربي'))
                    ->schema([
                        TextInput::make('name_ar')
                            ->required()
                            ->label(__('الاسم بالعربية'))
                            ->columnSpanFull(),
                        TextInput::make('desc_ar')
                            ->required()
                            ->label(__('desciption in arabic'))
                            ->columnSpanFull(),
                    ]),
                Section::make(__('المحتوى بالانجليزي'))
                    ->schema([
                        TextInput::make('name_en')
                            ->required()
                            ->label(__('الاسم بالإنجليزية'))
                            ->columnSpanFull(),
                        TextInput::make('desc_en')
                            ->required()
                            ->label(__('الوصف بالعربي'))
                            ->columnSpanFull(),

                    ]),
                Select::make('category_id')
                    ->relationship('category', 'name_' . app()->getLocale())
                    ->label(__('category'))
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->label(__('price'))
                    ->columnSpanFull(),
                TextInput::make('quantity')
                    ->required()
                    ->label(__('quantity'))
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->label(__('صورة المنتج'))
                    ->image()
                    ->directory('products')
                    ->preserveFilenames()
                    ->imageEditor()
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name_' . app()->getLocale())
                    ->searchable()
                    ->sortable(),
                TextColumn::make('desc_' . app()->getLocale())
                    ->searchable()
                    ->sortable(),
                TextColumn::make('quantity')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('price')
                    ->searchable()
                    ->sortable(),
                ImageColumn::make('image')
                    ->label(__('الصورة'))
                    ->circular()
                    ->size(60),
                TextColumn::make('category.name_' . app()->getLocale())
                    ->label(__('التصنيف'))
                    ->searchable()
                    ->sortable(),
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
