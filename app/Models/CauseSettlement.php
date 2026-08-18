<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class CauseSettlement extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'cause_id',
        'title',
        'description',
        'add_date',
        'documents',
        'amount'
    ];


    public function cause()
    {
        return $this->belongsTo(CauseApplication::class, 'cause_id', 'id');
    }
    public function paymentType()
    {
        return $this->belongsTo(CauseUtilizationPaymentType::class, 'payment_type_id', 'id');
    }
}
