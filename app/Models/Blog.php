<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
    public function category(){
        return $this->belongsTo(BlogCategory::class);
    }

    public function rHelpCenter(){
        return $this->belongsTo(HelpCenter::class,'help_center_id');
    }
}
