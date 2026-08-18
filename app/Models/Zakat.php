<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Zakat extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'raised_amount',
        'commission_percentage',
        'payment_gateway_charges',
    ];
}
