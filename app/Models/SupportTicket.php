<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    use HasFactory;
    protected $guarded = [];


    public static function generateNumber($start = 1000)
    {
        $last = self::latest('id')->first();
        return $last ? $last->ticket_number + 1 : $start;
    }


    public function supportDetails()
    {
        return $this->hasMany(SupportTicketDetail::class, 'ticket_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
