<?php

namespace App\Filament\Resources\AdressedPeople;

use App\Models\AdressedPerson;
use App\Filament\Resources\AdressedPeople\Pages\CreateAdressedPerson;
use App\Filament\Resources\AdressedPeople\Pages\EditAdressedPerson;
use App\Filament\Resources\AdressedPeople\Pages\ListAdressedPeople;
use App\Filament\Resources\AdressedPeople\Schemas\AdressedPersonForm;
use App\Filament\Resources\AdressedPeople\Tables\AdressedPeopleTable;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AdressedPersonResource extends Resource
{
    protected static ?string $navigationLabel = 'Dərkənarı ünvalanmış şəxslər';

protected static ?string $modelLabel = 'Dərkənarı ünvalanmış şəxs';

protected static ?string $pluralModelLabel = 'Dərkənarı ünvalanmış şəxslər';
    protected static ?string $model = AdressedPerson::class;

    protected static string|BackedEnum|null $navigationIcon = 'phosphor-person-arms-spread';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AdressedPersonForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdressedPeopleTable::configure($table);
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
            'index' => ListAdressedPeople::route('/'),
            //'create' => CreateAdressedPerson::route('/create'),
            //'edit' => EditAdressedPerson::route('/{record}/edit'),
        ];
    }
}
