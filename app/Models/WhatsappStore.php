<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsappStore extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id', 'alias', 'store_name', 'country_code', 'whatsapp_number',
        'logo', 'address', 'cover', 'newsletter_popup'
    ];
}
