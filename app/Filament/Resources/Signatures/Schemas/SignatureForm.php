<?php

namespace App\Filament\Resources\Signatures\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SignatureForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required(),
            ]);
    }
}
