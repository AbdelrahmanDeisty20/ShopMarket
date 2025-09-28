<?php

namespace App\Filament\Resources\QuestisonResource\Pages;

use App\Filament\Resources\QuestisonResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditQuestison extends EditRecord
{
    protected static string $resource = QuestisonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
