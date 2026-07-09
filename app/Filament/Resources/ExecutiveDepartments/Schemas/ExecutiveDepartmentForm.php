<?php

namespace App\Filament\Resources\ExecutiveDepartments\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExecutiveDepartmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required(),
            ]);
    }
}
