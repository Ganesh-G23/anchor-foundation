<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdditionalDonation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'title',
        'description',
        'youtube_url',
        'additional_information',
        'amount_list',
        'status',
    ];

    protected $casts = [
        'additional_information' => 'array',
        'amount_list' => 'array',
    ];

    public function donations()
    {
        return $this->hasMany(Donation::class, 'donation_id', 'id');
    }
}
