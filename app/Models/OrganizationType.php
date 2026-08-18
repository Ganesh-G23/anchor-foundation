<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrganizationType extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'description', 'status', 'entity_type_id'];

    public function entityType()
    {
        return $this->belongsTo(EntityType::class, 'entity_type_id');
    }
}
