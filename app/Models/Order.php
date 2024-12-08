<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function generateOrderNumber($start = 1000)
    {
        $lastOrder = self::latest('id')->first();
        return $lastOrder ? $lastOrder->order_number + 1 : $start;
    }


}
