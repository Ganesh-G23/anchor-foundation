<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class VolunteerPage extends Model
{
    protected $appends = ['image_path'];

    public function getImagePathAttribute()
    {
        return $this->image ? Storage::disk('public')->url('uploads/volunteerpage/' . $this->image) : null;
    }
}
