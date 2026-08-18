<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ManageFooter extends Model
{
    use HasFactory;

    protected $fillable = ['mobile', 'address', 'email','copy_rights','facebook','twitter','linkedin','youtube','instagram'];
}
