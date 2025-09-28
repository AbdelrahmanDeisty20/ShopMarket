<?php

namespace App\Filament\Resources\ChecoutResource\Pages;

use App\Filament\Resources\ChecoutResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditChecout extends EditRecord
{
    protected static string $resource = ChecoutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
