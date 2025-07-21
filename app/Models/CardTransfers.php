<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CardTransfers extends Model
{
    use HasFactory;
    protected $table = "card_transfer";


    public function card()
    {
        return $this->belongsTo(Card::class, 'card_id', 'id');
    }
}
