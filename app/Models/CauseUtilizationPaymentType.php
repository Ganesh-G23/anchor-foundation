<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CauseUtilizationPaymentType extends Model
{

    public function donationUtilizations()
    {
        return $this->hasMany(DonationUtilization::class, 'payment_type_id', 'id');
    }
}
