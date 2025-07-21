<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BackgroundImages extends Model
{
    use HasFactory;

    public function category()
    {
        return $this->belongsTo(BackgroundCategory::class, 'category_id');
    }
}
