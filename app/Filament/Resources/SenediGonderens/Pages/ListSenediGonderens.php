<?php

namespace App\Filament\Resources\SenediGonderens\Pages;

use App\Filament\Resources\SenediGonderens\SenediGonderenResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSenediGonderens extends ListRecords
{
    protected static string $resource = SenediGonderenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
