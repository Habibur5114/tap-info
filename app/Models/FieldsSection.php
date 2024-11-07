<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldsSection extends Model
{
    use HasFactory;

    public function inputs()
    {
        return $this->hasMany(FieldsInput::class, 'fields_section_id');
    }
}
