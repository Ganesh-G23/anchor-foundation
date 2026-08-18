<?php

namespace App\Models;

use App\Traits\HasGeoLocation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;

class CauseApplication extends Model
{
    use SoftDeletes, HasGeoLocation;

    public $appends = ['photos_path', 'primary_image_path','video_path', 'raised_amount_percentage', 'qr_image_path', 'actual_commission_amount', 'photo_path'];

    // protected $fillable = ['uid', 'entity_registration_id', 'name', 'description', 'amount', 'raised_amount', 'settled_amount', 'utilized_amount', 'remaining_amount', 'payment_gateway_charges', 'panel_charges', 'photos', 'special_appeal', 'deadline', 'latitude', 'longitude', 'qr_image_url', 'cause_application_status_id', 'approved_by', 'approved_at', 'rejected_by', 'rejected_at', 'comment', 'is_closed', 'commission_percentage', 'total_amount','settlement_total_amount','video'];

    protected $casts = [
        'photos' => 'array',
        'primary_image' => 'string',
        'video' => 'string',
    ];

    public function getPhotosPathAttribute()
    {
        if (!$this->photos) {
            return [];
        }

        return collect($this->photos)->map(fn($photo) => Storage::disk('public')->url('uploads/cause_applications/' . $photo));
    }

    public function getPrimaryImagePathAttribute()
    {
        return $this->primary_image ? Storage::disk('public')->url('uploads/cause_applications/' . $this->primary_image) : null;
    }

    public function getPhotoPathAttribute()
    {
        return $this->photo ? Storage::disk('public')->url('uploads/cause_applications/' . $this->photo) : null;
    }



    // public function getPhotosPathAttribute()
    // {
    //     $photos = $this->photos;
    //     $photoList = [];
    //     foreach ($photos as $photo) {
    //         $photoList[] = Storage::disk('public')->url('uploads/cause_applications/' . $photo);
    //     }
    //     return $photoList;
    // }

    public function entityRegistration()
    {
        return $this->belongsTo(EntityRegistration::class, 'entity_registration_id');
    }

    public function causeCategory()
    {
        return $this->belongsTo(CauseCategory::class);
    }

    public function quotations()
    {
        return $this->hasMany(CauseApplicationQuotation::class);
    }

    public function marketingexpenses()
    {
        return $this->hasMany(MarketingExpense::class,'donation_id', 'id');
    }

    public function approvedByUser()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejectedByUser()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function causeApplicationCategories()
    {
        return $this->hasMany(CauseApplicationCategory::class);
    }

    public function getQrImagePathAttribute()
    {
        return $this->qr_image_url ? Storage::disk('public')->url('uploads/causes_qr/' . $this->qr_image_url) : null;
    }

    public function causeApplicationStatus()
    {
        return $this->belongsTo(CauseApplicationStatus::class);
    }

    public function getRaisedAmountPercentageAttribute()
    {
        return $this->total_amount == 0 ? 0 : ceil((float) ($this->raised_amount / $this->total_amount) * 100);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class, 'donation_id', 'id');
    }
    public function donationUtilizations()
    {
        return $this->hasMany(DonationUtilization::class, 'donation_id', 'id');
    }

    public function settlements()
    {
        return $this->hasMany(CauseSettlement::class, 'cause_id', 'id');
    }

    public function getVideoPathAttribute()
    {
        return $this->video ? Storage::disk('public')->url('uploads/cause_applications/videos/' . $this->video) : null;
    }

    /**
     * Get the actual commission amount
     * Calculated as: (raised_amount * commission_percentage / 100) - payment_gateway_charges
     *
     * @return float
     */
    public function getActualCommissionAmountAttribute()
    {
        $raisedAmount = $this->attributes['raised_amount'] ?? 0;
        $commissionPercentage = $this->attributes['commission_percentage'] ?? 0;
        $commissionAmount = $raisedAmount * $commissionPercentage / 100;
        $pgCharges = $this->attributes['payment_gateway_charges'] ?? 0;
        $actualCommission = $commissionAmount - $pgCharges;

        return $actualCommission;
    }
}
