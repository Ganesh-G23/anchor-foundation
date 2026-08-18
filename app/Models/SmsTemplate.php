<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SmsTemplate extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'template_id',
        'template',
        'variables',
        'description',
        'status',
        'provider',
    ];

    protected $casts = [
        'variables' => 'array',
        'status' => 'integer',
    ];

    /**
     * Get active templates
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Get template by name
     */
    public function scopeByName($query, $name)
    {
        return $query->where('name', $name);
    }
}
