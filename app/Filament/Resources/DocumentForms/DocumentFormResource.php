<?php

namespace App\Filament\Resources\DocumentForms;

use App\Filament\Resources\DocumentForms\Pages\CreateDocumentForm;
use App\Filament\Resources\DocumentForms\Pages\EditDocumentForm;
use App\Filament\Resources\DocumentForms\Pages\ListDocumentForms;
use App\Filament\Resources\DocumentForms\Schemas\DocumentFormForm;
use App\Filament\Resources\DocumentForms\Tables\DocumentFormsTable;
use App\Models\DocumentForm;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DocumentFormResource extends Resource
{
    protected static ?string $navigationLabel = 'Formalar';

protected static ?string $modelLabel = 'Forma';

protected static ?string $pluralModelLabel = 'Formalar';
    protected static ?string $model = DocumentForm::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return DocumentFormForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DocumentFormsTable::configure($table);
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
            'index' => ListDocumentForms::route('/'),
            'create' => CreateDocumentForm::route('/create'),
            'edit' => EditDocumentForm::route('/{record}/edit'),
        ];
    }
}
