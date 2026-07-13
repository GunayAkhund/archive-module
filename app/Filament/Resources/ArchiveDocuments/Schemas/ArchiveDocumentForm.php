<?php

namespace App\Filament\Resources\ArchiveDocuments\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

use Filament\Forms\Components\Checkbox;

class ArchiveDocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ümumi məlumat')->schema([
                Select::make('sender_id')->label('Sənədi göndərən')->relationship('sender', 'name')->searchable()->required(),
                Select::make('document_type_id')->label('Sənədin növü')->relationship('documentType', 'name')->searchable()->required(),
                TextInput::make('incoming_N0')->label('Şöbəyə daxilolma N0')->required(),
                DatePicker::make('incoming_date')->label('Şöbəyə daxilolma tarixi')->required(),
                TextInput::make('document_N0')->label('Sənədin N0')->required(),
                DatePicker::make('document_date')->label('Sənədin tarixi')->required(),
                TextInput::make('organization')->label('Sənədi göndərənin şəxsin/qurumun adı')->required(),])->columns(2),


                Section::make('Məzmun')->schema([
                TextInput::make('adress')->label('Ünvan'),
                Textarea::make('subject')->label('Qısa məzmun')->autosize(),
                Select::make('document_form_id')->label('Forması')->relationship('documentForm', 'name')->searchable()->required(),
                Select::make('archive_type_id')->label('Tipi')->relationship('archiveType', 'name')->searchable()->required(),
                TextInput::make('page_count')->numeric()->label('Səhifələrin sayı'),
                TextInput::make('attachment_count')->numeric()->label('Əlavələrin sayı'),
])->columns(2),


                Section::make('İcra')->schema([

                Select::make('executive_department_id')->label('İcraçı şöbə')->relationship('executiveDepartment', 'name',)->searchable(),
                Select::make('adressedPeople')->label('Dərkənar ünvalanmış şəxslər')->relationship('adressedPeople', 'name',)->multiple()->searchable()->preload(),
                Select::make('signer_id')->label('Dərkənarı imzalayan şəxs')->relationship('signer','name', modifyQueryUsing: fn ($query) => $query->where('is_signer', true))->searchable()->preload(),
                Select::make('demand_id')->label('Tələb')->relationship('demand', 'name')->searchable(),
                DatePicker::make('last_date')->label('İcranın son günü'),])->columns(2),

                Section::make('Nəticə')->schema([
                Select::make('result_id')->label('Nəticə')->relationship('result', 'name')->searchable(),
                DatePicker::make('result_date')->label('Nəticə tarixi'),
                Checkbox::make('under_control')->label('Nəzarətə alınsın'),
                Textarea::make('answer')->label('Cavab')->autosize()->columnSpan('full'),])->columns(2),

                FileUpload::make('file')->label('Sənədin Elektron kopyası')->disk('public')->directory('archivefiles'),
            ]);
    }
}
