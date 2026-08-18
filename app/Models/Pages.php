<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;

class Pages extends Model
{
    protected $appends = ['image_path', 'video_path'];

    public function getImagePathAttribute()
    {
        return $this->image ? Storage::disk('public')->url('uploads/page/' . $this->image) : null;
    }

    public function getVideoPathAttribute()
    {
        return $this->video ? Storage::disk('public')->url('uploads/video/' . $this->video) : null;
    }
}
