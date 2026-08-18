<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EntityRegistrationStatus extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'color',
        'color_class',
        'status',
    ];

    const PENDING = 1;
    const IN_REVIEW = 2;
    const APPROVED = 3;
    const REJECTED = 4;
    const UPDATE_REQUIRED = 5;
}
