<?php

namespace App\Filament\Resources\Demands\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;

class DemandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required(),
                ToggleButtons::make('status')->boolean()->inline()->default(true),
            ]);
    }
}
