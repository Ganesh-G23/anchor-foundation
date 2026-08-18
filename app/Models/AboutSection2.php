<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AboutSection2 extends Model
{
    protected $appends = ['image_path', 'image1_path', 'image2_path', 'video_path'];

    public function getImagePathAttribute()
    {
        return $this->image ? Storage::disk('public')->url('uploads/aboutUsSection2/' . $this->image) : null;
    }
    public function getImage1PathAttribute()
    {
        return $this->image_1 ? Storage::disk('public')->url('uploads/aboutUsSection2/' . $this->image_1) : null;
    }
    public function getImage2PathAttribute()
    {
        return $this->image_2 ? Storage::disk('public')->url('uploads/aboutUsSection2/' . $this->image_2) : null;
    }

    public function getVideoPathAttribute()
    {
        return $this->video ? Storage::disk('public')->url('uploads/aboutUsSection2/' . $this->video) : null;
    }
}
