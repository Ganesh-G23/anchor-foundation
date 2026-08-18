<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Change from Model to Authenticatable
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class UserProfile extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'user_profiles'; // Ensure table name matches

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'password',
        'remember_token'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];
}
