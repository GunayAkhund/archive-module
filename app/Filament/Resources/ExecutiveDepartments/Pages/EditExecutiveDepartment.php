<?php

namespace App\Filament\Resources\ExecutiveDepartments\Pages;

use App\Filament\Resources\ExecutiveDepartments\ExecutiveDepartmentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditExecutiveDepartment extends EditRecord
{
    protected static string $resource = ExecutiveDepartmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
