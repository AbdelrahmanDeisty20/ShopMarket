<?php

namespace App\Filament\Pages;

use App\Settings\GeneralSettings;
use Cheesegrits\FilamentGoogleMaps\Fields\Map;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\SettingsPage;

class Settings extends SettingsPage
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string $settings = GeneralSettings::class;

    public static function getNavigationGroup(): ?string
    {
        return __('الإعدادات');
    }

    public static function getNavigationLabel(): string
    {
        return __('الإعدادات العامة');
    }

    public function getTitle(): string
    {
        return __('الإعدادات العامة');
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('الإعدادات')
                    ->columnSpanFull()
                    ->tabs([
                        Forms\Components\Tabs\Tab::make(__('المعلومات الأساسية'))
                            ->schema([
                                Forms\Components\TextInput::make('web_name_ar')
                                    ->label(__('اسم الموقع (عربي)'))
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('web_name_en')
                                    ->label(__('اسم الموقع (إنجليزي)'))
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('home_desc_ar')
                                    ->label(__('وصف الصفحة الرئيسية (عربي)'))
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('home_desc_en')
                                    ->label(__('وصف الصفحة الرئيسية (إنجليزي)'))
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Forms\Components\FileUpload::make('home_image')
                                    ->label(__('صورة الصفحة الرئيسية'))
                                    ->image()
                                    ->directory('settings')
                                    ->columnSpanFull(),
                            ]),

                        Forms\Components\Tabs\Tab::make(__('من نحن'))
                            ->schema([
                                Forms\Components\Textarea::make('who_we_ar')
                                    ->label(__('من نحن (عربي)'))
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('who_we_en')
                                    ->label(__('من نحن (إنجليزي)'))
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ]),

                        Forms\Components\Tabs\Tab::make(__('الرسالة والرؤية'))
                            ->schema([
                                Forms\Components\Textarea::make('mission_ar')
                                    ->label(__('الرسالة (عربي)'))
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('mission_en')
                                    ->label(__('الرسالة (إنجليزي)'))
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('vision_ar')
                                    ->label(__('الرؤية (عربي)'))
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('vision_en')
                                    ->label(__('الرؤية (إنجليزي)'))
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ]),

                        Forms\Components\Tabs\Tab::make(__('القيم'))
                            ->schema([
                                Forms\Components\Textarea::make('value_ar')
                                    ->label(__('القيم (عربي)'))
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('value_en')
                                    ->label(__('القيم (إنجليزي)'))
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ]),

                        Forms\Components\Tabs\Tab::make(__('الرئيس التنفيذي'))
                            ->schema([
                                Forms\Components\TextInput::make('ceo_ar')
                                    ->label(__('الرئيس التنفيذي (عربي)'))
                                    ->maxLength(255)
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('ceo_en')
                                    ->label(__('الرئيس التنفيذي (إنجليزي)'))
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                            ]),

                        Forms\Components\Tabs\Tab::make(__('المنتجات والدعم'))
                            ->schema([
                                Forms\Components\Textarea::make('product_ar')
                                    ->label(__('المنتجات (عربي)'))
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('product_en')
                                    ->label(__('المنتجات (إنجليزي)'))
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('support_ar')
                                    ->label(__('الدعم (عربي)'))
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('support_en')
                                    ->label(__('الدعم (إنجليزي)'))
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ]),

                        Forms\Components\Tabs\Tab::make(__('العنوان والموقع'))
                            ->schema([
                                Forms\Components\TextInput::make('address')
                                    ->label(__('العنوان'))
                                    ->required()
                                    ->maxLength(500)
                                    ->columnSpanFull(),

                                Map::make('location')
                                    ->label(__('الموقع على الخريطة'))
                                    ->columnSpanFull()
                                    ->height('400px')
                                    ->defaultZoom(5)
                                    ->autocomplete('address'),
                            ]),

                        Forms\Components\Tabs\Tab::make(__('إعدادات إضافية'))
                            ->schema([
                                Forms\Components\TextInput::make('commission')
                                    ->label(__('العمولة (%)'))
                                    ->numeric()
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }
}
