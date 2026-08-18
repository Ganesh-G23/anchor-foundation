<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EntityType extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'description', 'status'];
    const INDIVIDUAL = 1;
    const NON_INDIVIDUAL = 2;
}
