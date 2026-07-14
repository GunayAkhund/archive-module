<?php

namespace App\Filament\Resources\AdressedPeople\Schemas;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;

class AdressedPersonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required(),
                ToggleButtons::make('is_signer')->boolean()->inline()->default(true),
                ToggleButtons::make('status')->boolean()->inline()->default(true),
                // Checkbox::make('is_signer'),
                // Toggle::make('is_signer')
            ]);
    }
}
