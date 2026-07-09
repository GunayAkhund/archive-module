<?php

namespace App\Filament\Resources\ArchiveDocuments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

use Filament\Actions\Action;

class ArchiveDocumentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sender.name')->label('Sənədi Göndərən'),
                TextColumn::make('documentType.name')->label('Sənədin növü'),
                TextColumn::make('incoming_N0')->label('Şöbəyə Daxilolma N0-si'),
                TextColumn::make('incoming_date')->label('Şöbəyə Daxilolma Tarixi'),
                TextColumn::make('document_N0')->label('Sənədin N0-si'),
                TextColumn::make('document_date')->label('Sənədin tarixi'),
                TextColumn::make('organization')->label('Sənədi göndərənin şəxsin/qurumun adı'),
                TextColumn::make('adress')->label('Ünvan'),
                TextColumn::make('subject')->label('Qısa Məzmun'),
                TextColumn::make('documentForm.name')->label('Forması'),
                TextColumn::make('archiveType.name')->label('Tipi'),
                TextColumn::make('page_count')->label('Səhifələrin sayı'),
                TextColumn::make('attachment_count')->label('Əlavələrin sayı'),
                TextColumn::make('signature.name')->label('Dərkənarı imzalayan şəxs'),
                TextColumn::make('executiveDepartment.name')->label('İcraçı şöbə'),
                TextColumn::make('adressedPeople.name')->label('Dərkənar ünvalanmış şəxslər')
    ->badge()
    ->separator(','),
                TextColumn::make('demand.name')->label('Tələb'),
                TextColumn::make('last_date')->label('İcranın son günü'),
                TextColumn::make('result.name')->label('Nəticə'),
                TextColumn::make('result_date')->label('Nəticə tarixi'),
                IconColumn::make('under_control')->label('Nəzarətə alınsın')->boolean(),
                TextColumn::make('answer')->label('Cavab'),
                TextColumn::make('file')->label('Fayl')->url(fn ($record) => asset('storage/' . $record->file), true)->openUrlInNewTab(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
