<?php

namespace App\Filament\Resources\ArchiveDocuments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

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
                TextColumn::make('adress')->label('Ünvan'),
                TextColumn::make('subject')->label('Qısa Məzmun'),
                TextColumn::make('documentForm.name')->label('Forması'),
                TextColumn::make('archiveType.name')->label('Tipi'),
                TextColumn::make('page_count')->label('Səhifələrin sayı'),
                TextColumn::make('attachment_count')->label('Əlavələrin sayı'),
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
