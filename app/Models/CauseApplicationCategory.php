<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CauseApplicationCategory extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'cause_application_id',
        'cause_category_id'
    ];

    public function causeApplication()
    {
        return $this->belongsTo(CauseApplication::class);
    }

    public function causeCategory()
    {
        return $this->belongsTo(CauseCategory::class);
    }

}
