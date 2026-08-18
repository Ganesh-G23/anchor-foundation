<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VolunteerEnquiry extends Model
{
    protected $table = 'volunteer_enquiry';
    use SoftDeletes;
}
