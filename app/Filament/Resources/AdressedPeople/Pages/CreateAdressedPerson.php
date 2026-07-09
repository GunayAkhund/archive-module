<?php

namespace App\Filament\Resources\AdressedPeople\Pages;

use App\Filament\Resources\AdressedPeople\AdressedPersonResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAdressedPerson extends CreateRecord
{
    protected static string $resource = AdressedPersonResource::class;
}
