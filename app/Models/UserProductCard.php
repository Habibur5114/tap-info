<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProductCard extends Model
{
    protected $guarded = [];

    // public function userproduct()
    // {
    //     return $this->hasMany(UserProduct::class);
    // }
    public function userproduct()
    {
        return $this->belongsTo(UserProduct::class, 'user_product_id');
    }
    public function vcard()
    {
        return $this->hasOne(card::class,'id','user_card_id');
    }


}
