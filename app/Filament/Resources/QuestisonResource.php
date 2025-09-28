<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuestisonResource\Pages;
use App\Filament\Resources\QuestisonResource\RelationManagers;
use App\Models\Questison;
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

class QuestisonResource extends Resource
{
    protected static ?string $model = Questison::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getModelLabel(): string
    {
        return __('سؤال جديد');
    }

    public static function getPluralModelLabel(): string
    {
        return __('الأسئلة');
    }

    public static function getNavigationLabel(): string
    {
        return __('الاسئلة');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('اسئلتك بالعربي'))
                    ->schema([
                        TextInput::make('questions_ar')
                            ->required()
                            ->label(__('السؤال بالعربي'))
                            ->columnSpanFull(),
                        TextInput::make('answers_ar')
                            ->required()
                            ->label(__('الاجابة بالانجليزي'))
                            ->columnSpanFull(),
                    ]),
                    Section::make(__('اسئلتك بالانجليزي'))
                    ->schema([
                        TextInput::make('questions_en')
                            ->required()
                            ->label(__('السؤال بالانجليزي'))
                            ->columnSpanFull(),
                        TextInput::make('answers_en')
                        ->label(__('الاجابة بالانجيليزي'))
                            ->required()
                            ->columnSpanFull(),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('questions_'.app()->getLocale())
                ->label(__('questions'))
                ->searchable()
                ->sortable(),
                TextColumn::make('answers_'.app()->getLocale())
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
            'index' => Pages\ListQuestisons::route('/'),
            'create' => Pages\CreateQuestison::route('/create'),
            'edit' => Pages\EditQuestison::route('/{record}/edit'),
        ];
    }
}
