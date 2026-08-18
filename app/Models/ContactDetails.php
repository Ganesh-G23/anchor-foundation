<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class ContactDetails extends Model
{
    use HasFactory;

    protected $fillable = ['mobile', 'address', 'email'];
}
