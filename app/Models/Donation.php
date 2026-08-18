<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Donation extends Model
{
    use SoftDeletes;

    protected $fillable = ['donation_number', 'order_type', 'donation_type_id', 'donation_id', 'order_id', 'donor_id', 'is_anonymous', 'donor_name', 'donor_email', 'donor_contact', 'comment', 'payment_gateway_charges', 'panel_charges', 'total_amount', 'donation_amount'];

    public function cause()
    {
        return $this->belongsTo(CauseApplication::class, 'donation_id', 'id');
    }

    public function causeApplication()
    {
        return $this->belongsTo(CauseApplication::class, 'donation_id', 'id');
    }

    public function initiative()
    {
        return $this->belongsTo(OurInitiative::class, 'donation_id', 'id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'donation_id', 'id');
    }

    public function donor()
    {
        return $this->belongsTo(Donor::class, 'donor_id', 'id');
    }

    public function order()
    {
        return $this->belongsTo(Orders::class, 'order_id', 'id');
    }

    public function donationCampaign()
    {
        return $this->belongsTo(AdditionalDonation::class, 'donation_id', 'id');
    }

    public function zakat()
    {
        return $this->belongsTo(Zakat::class, 'donation_id', 'id');
    }
}
