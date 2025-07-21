<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CardSocial extends Model
{
    use HasFactory;

    protected $table = "vcard_socials";

    protected $fillable = ['id', 'card_id'];


}
