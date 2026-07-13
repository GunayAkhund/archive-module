<?php

namespace App\Filament\Resources\ArchiveDocuments\Pages;

use App\Filament\Resources\ArchiveDocuments\ArchiveDocumentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use PhpParser\Node\Stmt\Label;

class ListArchiveDocuments extends ListRecords
{
    protected static string $resource = ArchiveDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('')->icon('phosphor-plus-circle'),
        ];
    }
}
