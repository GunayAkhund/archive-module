<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdressedPerson extends Model
{
    protected $fillable =['name','is_signer', 'status',];

    protected function casts()
    {
        return [
            'status' => 'boolean',
            'is_signer' => 'boolean',
        ];
    }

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
