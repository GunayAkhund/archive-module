<?php

namespace App\Filament\Resources\SenediGonderens;

use App\Filament\Resources\SenediGonderens\Pages\CreateSenediGonderen;
use App\Filament\Resources\SenediGonderens\Pages\EditSenediGonderen;
use App\Filament\Resources\SenediGonderens\Pages\ListSenediGonderens;
use App\Filament\Resources\SenediGonderens\Schemas\SenediGonderenForm;
use App\Filament\Resources\SenediGonderens\Tables\SenediGonderensTable;
use App\Models\SenediGonderen;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SenediGonderenResource extends Resource
{
    protected static ?string $model = SenediGonderen::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return SenediGonderenForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SenediGonderensTable::configure($table);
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
            'index' => ListSenediGonderens::route('/'),
            'create' => CreateSenediGonderen::route('/create'),
            'edit' => EditSenediGonderen::route('/{record}/edit'),
        ];
    }
}
