<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProduct extends Model
{

    public function currency() {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

 public function cards()
{
    return $this->hasMany(UserProductCard::class, 'user_product_id');
}



}
