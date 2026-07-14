<?php

namespace App\Filament\Resources\ArchiveTypes\Pages;

use App\Filament\Resources\ArchiveTypes\ArchiveTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListArchiveTypes extends ListRecords
{
    protected static string $resource = ArchiveTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('')->icon('phosphor-plus-circle'),
        ];
    }
}
