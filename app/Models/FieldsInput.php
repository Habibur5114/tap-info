<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldsInput extends Model
{
    use HasFactory;

    public function section()
    {
        return $this->belongsTo(FieldsSection::class, 'fields_section_id');
    }
}
