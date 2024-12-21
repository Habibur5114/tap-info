<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportTicketFile extends Model
{
    use HasFactory;

    public function supportTicketDetail()
    {
        return $this->belongsTo(SupportTicketDetail::class, 'support_ticket_detail_id', 'id');
    }
}
