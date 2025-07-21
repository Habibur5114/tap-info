<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements MustVerifyEmail
{

    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $guarded = [];

    protected $guard = 'user';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_code',
        'name',
        'last_name',
        'username',
        'email',
        'password',
        'provider',
        'phone',
        'address',
        'image',
        'current_pan_id',
        'current_pan_name',
        'current_pan_valid_date',
        'verification_code',
        'email_verified_at',
        'current_pan_start_date',
        'card_limit',
        'digital_wallet',
        'self_branding',
        'analytics',

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Always encrypt password when it is updated.
     *
     * @param $value
     * @return string
     */
    // public function setPasswordAttribute($value)
    // {
    //     $this->attributes['password'] = bcrypt($value);
    // }

    public function role()
    {
        return $this->belongsTo('App\Models\Role');
    }

    public function userPlan()
    {
        return $this->belongsTo(Plan::class, 'current_pan_id');
    }

    public function card()
    {
        return $this->hasMany(Card::class, 'user_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    public function supportTicket()
    {
        return $this->hasMany(SupportTicket::class);
    }
    public function supportDetails()
    {
        return $this->hasMany(SupportTicketDetail::class, 'user_id', 'id');
    }

    public function userContacts()
    {
        return $this->hasMany(UserContacts::class, 'user_id');
    }
}
