<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProduct extends Model
{

    protected $guarded = [];
    public function vcard() {
        return $this->belongsTo(Card::class, 'id');
    }

    public function currency() {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function userProductCards() {
        return $this->hasMany(UserProductCard::class);
    }

    
}
