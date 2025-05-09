<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProductCard extends Model
{

    protected $table = 'user_product_cards';



  public function ucard()
{
    return $this->belongsTo(Card::class, 'user_card_id');
}


}
