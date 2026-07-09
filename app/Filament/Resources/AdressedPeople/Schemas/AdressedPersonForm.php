<?php

namespace App\Filament\Resources\AdressedPeople\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AdressedPersonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required(),
            ]);
    }
}
