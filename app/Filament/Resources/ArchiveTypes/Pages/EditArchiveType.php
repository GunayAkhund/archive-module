<?php

namespace App\Filament\Resources\ArchiveTypes\Pages;

use App\Filament\Resources\ArchiveTypes\ArchiveTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditArchiveType extends EditRecord
{
    protected static string $resource = ArchiveTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
