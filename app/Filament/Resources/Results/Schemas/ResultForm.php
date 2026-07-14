<?php

namespace App\Filament\Resources\Results\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;

class ResultForm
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
