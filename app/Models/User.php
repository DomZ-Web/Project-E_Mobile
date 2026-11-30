<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['username', 'email', 'password', 'is_staff'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['is_staff' => 'boolean'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
