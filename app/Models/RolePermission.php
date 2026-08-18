<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    protected $fillable = ['role_id', 'module_id', 'can_create', 'can_read', 'can_update', 'can_delete', 'can_import', 'can_export'];

    function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    function module()
    {
        return $this->belongsTo(Module::class, 'module_id');
    }
}
