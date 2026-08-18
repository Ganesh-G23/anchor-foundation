<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class BankStatus extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'color',
        'comment',
        'bank_approved_by',
        'bank_approved_at',
        'bank_verification_status_id',
        'color_class',
        'status',
    ];

    const PENDING = 1;
    const IN_REVIEW = 2;
    const APPROVED = 3;
    const REJECTED = 4;
    const UPDATE_REQUIRED = 5;
}
