<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsappStoreSeo extends Model
{
    use HasFactory;
    protected $fillable = [
        'whatsapp_store_id',
        'site_title',
        'home_title',
        'meta_keyword',
        'meta_description',
        'google_analytics',
    ];
}
