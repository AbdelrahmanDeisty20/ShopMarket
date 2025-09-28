<?php

namespace App\Filament\Resources\ChecoutResource\Pages;

use App\Filament\Resources\ChecoutResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListChecouts extends ListRecords
{
    protected static string $resource = ChecoutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
