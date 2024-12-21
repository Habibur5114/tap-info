<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportTicketDetail extends Model
{
    use HasFactory;

    public function supportFiles()
    {
        return $this->hasMany(SupportTicketFile::class, "support_ticket_detail_id", "id");
    }
}
