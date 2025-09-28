<?php

namespace App\Filament\Resources\QuestisonResource\Pages;

use App\Filament\Resources\QuestisonResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListQuestisons extends ListRecords
{
    protected static string $resource = QuestisonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
