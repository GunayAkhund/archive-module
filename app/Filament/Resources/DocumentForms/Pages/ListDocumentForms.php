<?php

namespace App\Filament\Resources\DocumentForms\Pages;

use App\Filament\Resources\DocumentForms\DocumentFormResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDocumentForms extends ListRecords
{
    protected static string $resource = DocumentFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('')->icon('phosphor-plus-circle'),
        ];
    }
}
