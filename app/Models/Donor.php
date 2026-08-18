<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Donor extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'donor_name',
        'donor_email',
        'donor_contact',
        'address1',
        'address2',
        'city',
        'state',
        'pincode',
        'country',
    ];

    public function donations()
    {
        return $this->hasMany(Donation::class, 'donor_id', 'id');
    }
}
