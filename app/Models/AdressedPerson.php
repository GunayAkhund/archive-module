<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdressedPerson extends Model
{
    protected $fillable =['name','is_signer'];

    public function archiveDocuments()
{
    return $this->belongsToMany(
        ArchiveDocument::class,
        'archive_document_adressed_person',
        'adressed_person_id',
        'archive_document_id'
    );
}
}
