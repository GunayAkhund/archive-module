<?php

namespace App\Filament\Resources\AdressedPeople\Pages;

use App\Filament\Resources\AdressedPeople\AdressedPersonResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAdressedPerson extends EditRecord
{
    protected static string $resource = AdressedPersonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
