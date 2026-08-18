<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPermission extends Model
{
    protected $fillable = ['user_id', 'module_id', 'can_create', 'can_read', 'can_update', 'can_delete', 'can_import', 'can_export'];

    function module()
    {
        return $this->belongsTo(Module::class, 'module_id');
    }
}
