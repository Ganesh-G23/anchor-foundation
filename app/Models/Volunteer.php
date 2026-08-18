<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Volunteer extends Model
{
    use SoftDeletes;

    protected $appends = ['image_path'];

    protected $casts = [
        'skills' => 'array',
    ];

    public function getImagePathAttribute()
    {
        return $this->image ? Storage::disk('public')->url('uploads/volunteer/' . $this->image) : null;
    }
}
