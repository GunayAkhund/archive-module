<?php

namespace App\Filament\Resources\SenediGonderens\Pages;

use App\Filament\Resources\SenediGonderens\SenediGonderenResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSenediGonderen extends EditRecord
{
    protected static string $resource = SenediGonderenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
