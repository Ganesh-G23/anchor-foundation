<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class MarketingExpense extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'donation_type_id',
        'donation_id',
        'title',
        'remark',
        'date',
        'attachments',
        'payment_type_id',
        'payment_reference_no',
        'amount',
    ];

    public $appends = ['attachments_path'];
    protected $casts = [
        'attachments' => 'array',
    ];

    public function causeApplication()
    {
        return $this->belongsTo(CauseApplication::class, 'donation_id', 'id');
    }

    public function paymentType()
    {
        return $this->belongsTo(CauseUtilizationPaymentType::class, 'payment_type_id', 'id');
    }

    public function getAttachmentsPathAttribute()
    {
        if (empty($this->attachments) || !is_array($this->attachments)) {
            return [];
        }

        return array_map(function ($attachment) {
            return Storage::disk('public')->url('uploads/marketing_expenses/' . $attachment);
        }, $this->attachments);
    }
}
