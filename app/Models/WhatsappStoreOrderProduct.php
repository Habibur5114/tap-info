<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsappStoreOrderProduct extends Model
{
    use HasFactory;
    protected $fillable = [
        'whatsapp_store_id',
        'product_id',
        'order_id',
        'name',
        'phone',
        'status',
        'order_date',
    ];
}
