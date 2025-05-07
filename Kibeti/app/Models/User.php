<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'referral_code',
        'referred_by',
        'referral_level',
        'wallet_balance',
    ];

    protected $hidden = [
        'password',
    ];

    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }

    public function referredUsers()
    {
        return $this->hasMany(User::class, 'referred_by', 'referral_code');
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}
