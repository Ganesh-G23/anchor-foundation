<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class DonationUtilization extends Model
{
    use SoftDeletes;

    protected $casts = [
        'attachments' => 'array',
    ];
    public $appends = ['attachments_path'];

    public function getAttachmentsPathAttribute()
    {
        if (empty($this->attachments) || !is_array($this->attachments)) {
            return [];
        }

        return array_map(function ($attachment) {
            return Storage::disk('public')->url('uploads/donationutilization/' . $attachment); 
        }, $this->attachments);
    }

    public function causeApplication()
    {
        return $this->belongsTo(CauseApplication::class, 'donation_id', 'id');
    }

    public function initiative()
    {
        return $this->belongsTo(OurInitiative::class, 'donation_id', 'id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'donation_id', 'id');
    }

    public function paymentType()
    {
        return $this->belongsTo(CauseUtilizationPaymentType::class, 'payment_type_id', 'id');
    }
}
