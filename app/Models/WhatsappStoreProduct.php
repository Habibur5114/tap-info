<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsappStoreProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'whatsapp_store_id',
        'category_id',
        'name',
        'net_price',
        'selling_price',
        'currency',
        'total_stock',
        'available_stock',
        'description',
        'product_image',
    ];
}
