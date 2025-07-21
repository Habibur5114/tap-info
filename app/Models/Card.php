<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Card extends Model
{
    use HasFactory;
    protected $table = "vcards";

    public function vcardSocials()
    {
        return $this->hasMany(CardSocial::class, 'vcard_id')->orderBy('order_id');
    }

    public function icons(): HasOne
    {
        return $this->hasOne(SocialIcon::class, 'vcard_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function analytics(): HasMany
    {
        return $this->hasMany(CardAnalytic::class, 'vcard_id', 'id');
    }

    public function vcardQr(): HasOne
    {
        return $this->hasOne(VcardQr::class, 'vcard_id');
    }

    public function userproduct()
    {
        return $this->hasMany(UserProduct::class);
    }


    public function businessHour(): HasOne
    {
        return $this->hasOne(VcardBusinessHour::class, 'vcard_id');
    }

    public function views()
    {
        return $this->hasMany(VcardView::class,'vcard_id','id');
    }

    public function contactSaves()
    {
        return $this->hasMany(VcardContactSave::class,'vcard_id','id');
    }

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class,'vcard_id','id');
    }








}
