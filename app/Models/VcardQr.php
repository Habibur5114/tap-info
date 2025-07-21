<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VcardQr extends Model
{
    use HasFactory;

    protected $table = 'vcard_qr';
    protected $guarded = [];

    public function vcard(): BelongsTo
    {
        return $this->belongsTo(Card::class, 'vcard_id');
    }

    public function user():BelongsTo
    {
        return $this->belongsTo(User::class,'user_id','id');
    }
}
