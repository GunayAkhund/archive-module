<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
    ];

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

}
