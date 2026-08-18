<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Orders extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_number',
        'order_type',
        'donation_type',
        'donation_id',
        'cause_application_id',
        'initiative_id',
        'is_anonymous',
        'donor_name',
        'donor_email',
        'donor_contact',
        'company_name',
        'pincode',
        'city',
        'house_number',
        'comment',
        'payment_gateway_charges',
        'panel_charges',
        'total_amount',
        'donation_amount',
        'amount',
        'payment_status',
        'transaction_id',
        'transaction_response',
        'payment_gateway_id',
    ];

    public function initiative()
    {
        return $this->belongsTo(OurInitiative::class, 'donation_id', 'id');
    }

    public function causeApplication()
    {
        return $this->belongsTo(CauseApplication::class, 'donation_id', 'id');
    }

    public function donation()
    {
        return $this->hasMany(Donation::class, 'id', 'donation_id');
    }
}
