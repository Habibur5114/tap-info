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

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
