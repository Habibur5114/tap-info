<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VcardView extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function card(){
        $this->hasOne(Card::class);
    }
}
