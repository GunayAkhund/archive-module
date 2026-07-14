<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchiveType extends Model
{
    protected $fillable =['name', 'status',];

    protected function casts()
    {
        return [
            'status' => 'boolean',
        ];
    }
}
