<?php

namespace App\Filament\Resources\ExecutiveDepartments\Pages;

use App\Filament\Resources\ExecutiveDepartments\ExecutiveDepartmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListExecutiveDepartments extends ListRecords
{
    protected static string $resource = ExecutiveDepartmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('')->icon('phosphor-plus-circle'),
        ];
    }
}
