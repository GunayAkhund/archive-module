<?php

namespace App\Filament\Resources\ArchiveTypes;

use App\Filament\Resources\ArchiveTypes\Pages\CreateArchiveType;
use App\Filament\Resources\ArchiveTypes\Pages\EditArchiveType;
use App\Filament\Resources\ArchiveTypes\Pages\ListArchiveTypes;
use App\Filament\Resources\ArchiveTypes\Schemas\ArchiveTypeForm;
use App\Filament\Resources\ArchiveTypes\Tables\ArchiveTypesTable;
use App\Models\ArchiveType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ArchiveTypeResource extends Resource
{
    protected static ?string $navigationLabel = 'Tiplər';

protected static ?string $modelLabel = 'Tip';

protected static ?string $pluralModelLabel = 'Tiplər';
    protected static ?string $model = ArchiveType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return ArchiveTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ArchiveTypesTable::configure($table);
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
            'index' => ListArchiveTypes::route('/'),
            'create' => CreateArchiveType::route('/create'),
            'edit' => EditArchiveType::route('/{record}/edit'),
        ];
    }
}
