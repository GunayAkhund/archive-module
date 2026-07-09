<?php

namespace App\Filament\Resources\ExecutiveDepartments;

use App\Filament\Resources\ExecutiveDepartments\Pages\CreateExecutiveDepartment;
use App\Filament\Resources\ExecutiveDepartments\Pages\EditExecutiveDepartment;
use App\Filament\Resources\ExecutiveDepartments\Pages\ListExecutiveDepartments;
use App\Filament\Resources\ExecutiveDepartments\Schemas\ExecutiveDepartmentForm;
use App\Filament\Resources\ExecutiveDepartments\Tables\ExecutiveDepartmentsTable;
use App\Models\ExecutiveDepartment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ExecutiveDepartmentResource extends Resource
{
    protected static ?string $navigationLabel = 'İcraçı şöbələr';

protected static ?string $modelLabel = 'İcraçı şöbə';

protected static ?string $pluralModelLabel = 'İcraçı şöbələr';
    protected static ?string $model = ExecutiveDepartment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return ExecutiveDepartmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ExecutiveDepartmentsTable::configure($table);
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
            'index' => ListExecutiveDepartments::route('/'),
            'create' => CreateExecutiveDepartment::route('/create'),
            'edit' => EditExecutiveDepartment::route('/{record}/edit'),
        ];
    }
}
