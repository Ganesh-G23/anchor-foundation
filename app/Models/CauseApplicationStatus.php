<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CauseApplicationStatus extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'color',
        'color_class',
        'status',
    ];

    const PENDING_FOR_REVIEW = 1;
    const IN_REVIEW = 2;
    const APPROVED = 3;
    const REJECTED = 4;
    const UPDATE_REQUIRED = 5;
    const ON_HOLD = 6;
    const CAMPAIGN_REPORT_PENDING = 7;
    const CAMPAIGN_REPORT_APPROVED = 8;
    const CAMPAIGN_REPORT_REJECTED = 9;
    const CAMPAIGN_COMPLETED = 10;
}
