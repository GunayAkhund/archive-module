<?php

namespace App\Filament\Resources\AdressedPeople\Pages;

use App\Filament\Resources\AdressedPeople\AdressedPersonResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAdressedPeople extends ListRecords
{
    protected static string $resource = AdressedPersonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('')->icon('phosphor-plus-circle'),
        ];
    }
}
