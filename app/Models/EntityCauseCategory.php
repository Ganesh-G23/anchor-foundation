<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EntityCauseCategory extends Model
{
    protected $fillable = [
        'entity_registration_id',
        'cause_category_id'
    ];

    // Relationships
    public function entityRegistration()
    {
        return $this->belongsTo(EntityRegistration::class);
    }

    public function causeCategory()
    {
        return $this->belongsTo(CauseCategory::class);
    }
}
