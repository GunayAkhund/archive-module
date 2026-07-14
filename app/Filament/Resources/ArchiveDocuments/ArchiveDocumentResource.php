<?php

namespace App\Filament\Resources\ArchiveDocuments;

use App\Filament\Resources\ArchiveDocuments\Pages\CreateArchiveDocument;
use App\Filament\Resources\ArchiveDocuments\Pages\EditArchiveDocument;
use App\Filament\Resources\ArchiveDocuments\Pages\ListArchiveDocuments;
use App\Filament\Resources\ArchiveDocuments\Schemas\ArchiveDocumentForm;
use App\Filament\Resources\ArchiveDocuments\Tables\ArchiveDocumentsTable;
use App\Models\ArchiveDocument;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ArchiveDocumentResource extends Resource
{
    protected static ?string $navigationLabel = 'Arxiv sənədləri';


protected static ?string $modelLabel = 'Arxiv sənədi';

protected static ?string $pluralModelLabel = 'Arxiv sənədləri';
    protected static ?string $model = ArchiveDocument::class;

    protected static string|BackedEnum|null $navigationIcon = 'phosphor-archive';
    //Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ArchiveDocumentForm::configure($schema);

    }

    public static function table(Table $table): Table
    {
        return ArchiveDocumentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListArchiveDocuments::route('/'),
            'create' => CreateArchiveDocument::route('/create'),
            'edit' => EditArchiveDocument::route('/{record}/edit'),
        ];
    }
}
