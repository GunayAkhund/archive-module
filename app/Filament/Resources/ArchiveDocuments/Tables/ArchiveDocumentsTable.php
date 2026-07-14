<?php

namespace App\Filament\Resources\ArchiveDocuments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

use Filament\Actions\Action;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\IconEntry;

class ArchiveDocumentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sender.name')->label('Sənədi Göndərən'),
                TextColumn::make('documentType.name')->label('Sənədin növü'),
                TextColumn::make('incoming_N0')->label('Şöbəyə Daxilolma N0-si'),
                TextColumn::make('incoming_date')->label('Şöbəyə Daxilolma Tarixi')->date(),
                TextColumn::make('document_N0')->label('Sənədin N0-si'),
                TextColumn::make('document_date')->label('Sənədin tarixi')->date(),
                TextColumn::make('documentForm.name')->label('Forması'),
                TextColumn::make('archiveType.name')->label('Tipi'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('info')->label('Ətraflı')->icon('phosphor-info')
        ->infolist([
            Section::make('Məzmun')
    ->inlineLabel()->collapsed()
    ->schema([
            TextEntry::make('organization')->label('Sənədi göndərənin şəxsin/qurumun adı')->alignCenter(),
            TextEntry::make('adress')->label('Ünvan'),
            TextEntry::make('subject')->label('Qısa məzmun'),
            TextEntry::make('page_count')->label('Səhifələrin sayı'),
            TextEntry::make('attachment_count')->label('Əlavələrin sayı'),]),


            Section::make('İcra')
    ->inlineLabel()->collapsed()
    ->schema([
            TextEntry::make('signer.name')->label('Dərkənarı imzalayan şəxs'),
            TextEntry::make('executiveDepartment.name')->label('İcraçı şöbə'),
            TextEntry::make('adressedPeople.name')->label('Dərkənar ünvalanmış şəxslər')->badge()->separator(','),
            TextEntry::make('demand.name')->label('Tələb'),
            TextEntry::make('last_date')->label('İcranın son günü')->date(),]),

            Section::make('Nəticə')
    ->inlineLabel()->collapsed()
    ->schema([
            TextEntry::make('result.name')->label('Nəticə'),
            TextEntry::make('result_date')->label('Nəticə tarixi')->date(),
            TextEntry::make('answer')->label('Cavab'),
            IconEntry::make('under_control')->label('Nəzarətə alınsın')->boolean(),
            TextEntry::make('file')->label('Fayl')->url(fn ($record) => asset('storage/' . $record->file), true)->openUrlInNewTab(),]),
        ])
        ->modalSubmitAction(false),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
