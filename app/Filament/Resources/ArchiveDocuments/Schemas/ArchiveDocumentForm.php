<?php

namespace App\Filament\Resources\ArchiveDocuments\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class ArchiveDocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('senedi_gonderen_id')->relationship('senediGonderen', 'name')->required(),
                Select::make('document_type_id')->relationship('documentType', 'name')->required(),
                Select::make('document_form_id')->relationship('documentForm', 'name')->required(),
                Select::make('archive_type_id')->relationship('archiveType', 'name')->required(),
            ]);
    }
}
