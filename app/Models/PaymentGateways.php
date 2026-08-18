<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentGateways extends Model
{
    protected $fillable = [
        'name',
        'payment_gateway_name',
        'key1',
        'key2',
        'key3',
        'key4',
        'key5',
        'status',
    ];

    protected $casts = [
        'status' => 'integer',
    ];
}
