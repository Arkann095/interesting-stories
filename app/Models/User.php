<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_moderator',  
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];


    protected $casts = [
        'is_moderator' => 'boolean',  
    ];

    public function stories()
    {
        return $this->hasMany(Story::class);
    }

    public function isModerator()
    {
        return $this->is_moderator;
    }
}