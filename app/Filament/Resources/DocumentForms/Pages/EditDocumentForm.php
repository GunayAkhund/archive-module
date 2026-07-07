<?php

namespace App\Filament\Resources\DocumentForms\Pages;

use App\Filament\Resources\DocumentForms\DocumentFormResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDocumentForm extends EditRecord
{
    protected static string $resource = DocumentFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
