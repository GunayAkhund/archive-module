<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\AdressedPerson;
class ArchiveDocument extends Model
{
    protected $fillable = [
        'sender_id',
        'document_type_id',
        'incoming_N0',
        'incoming_date',
        'document_N0',
        'document_date',
        'adress',
        'subject',
        'document_form_id',
        'archive_type_id',
        'page_count',
        'attachment_count',
        'file',
        'last_date',
        'result_id',
        'result_date',
        'under_control',
        'answer',
        'organization',
        'signer_id',

    ];

    protected function casts()
    {
        return [
            'incoming_date' => 'date',
            'document_date' => 'date',
            'last_date' => 'date',
            'result_date' => 'date',
        ];
    }

    public function sender()
    {
        return $this->belongsTo(Sender::class);
    }

    public function documentType()
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function documentForm()
    {
        return $this->belongsTo(DocumentForm::class);
    }

    public function archiveType()
    {
        return $this->belongsTo(ArchiveType::class);
    }



    public function demand()
    {
        return $this->belongsTo(Demand::class);
    }

    public function result()
    {
        return $this->belongsTo(Result::class);
    }

    public function executiveDepartment()
    {
        return $this->belongsTo(ExecutiveDepartment::class);
    }

    public function adressedPeople()
{
    return $this->belongsToMany(
        AdressedPerson::class,
        'archive_document_adressed_person',
        'archive_document_id',
        'adressed_person_id'
    );}

    public function signer()
{
    return $this->belongsTo(AdressedPerson::class);}




}
