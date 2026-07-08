<?php

namespace App\Filament\Resources\ArchiveDocuments\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ArchiveDocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('sender_id')->relationship('sender', 'name')->required(),
                Select::make('document_type_id')->relationship('documentType', 'name')->required(),
                TextInput::make('incoming_N0')->required(),
                DatePicker::make('incoming_date')->required(),
                TextInput::make('document_N0')->required(),
                DatePicker::make('document_date')->required(),
                TextInput::make('adress')->required(),
                TextInput::make('subject')->required(),
                Select::make('document_form_id')->relationship('documentForm', 'name')->required(),
                Select::make('archive_type_id')->relationship('archiveType', 'name')->required(),
                TextInput::make('page_count')->required(),
                TextInput::make('attachment_count')->required(),
                FileUpload::make('file')->disk('public')->directory('archivefiles')->multiple()
            ]);
    }
}
