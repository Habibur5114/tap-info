<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsappStoresCategory extends Model
{
    use HasFactory;
    protected $fillable = ['whatsapp_store_id', 'name', 'img'];
}
