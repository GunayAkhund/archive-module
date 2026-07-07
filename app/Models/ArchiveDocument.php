<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchiveDocument extends Model
{
    protected $fillable =['senedi_gonderen_id', 'document_type_id', 'document_form_id', 'archive_type_id', 'daxilolma_N0', 'daxilolma_tarixi', 'senedin_N0', 'senedin_tarixi', 'gonderen_ad', 'unvan', 'mezmun', 'sehife_sayi', 'elave_sayi'];
}
