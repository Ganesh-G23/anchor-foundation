<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MakeATajweed extends Model
{
   use HasFactory;

    protected $fillable = ['title', 'content','goal','raised_amount'];
}
