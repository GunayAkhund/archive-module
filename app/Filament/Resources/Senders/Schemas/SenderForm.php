<?php

namespace App\Filament\Resources\Senders\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;

class SenderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Sənədi göndərən')->required(),
                ToggleButtons::make('status')->boolean()->inline()->default(true),
            ]);
    }
}
