<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;

class AboutSection1 extends Model
{
    protected $appends = ['image1_path', 'image2_path', 'image3_path', 'image4_path'];

    public function getImage1PathAttribute()
    {
        return $this->image1 ? Storage::disk('public')->url('uploads/aboutUsSection1/' . $this->image1) : null;
    }
    public function getImage2PathAttribute()
    {
        return $this->image2 ? Storage::disk('public')->url('uploads/aboutUsSection1/' . $this->image2) : null;
    }
    public function getImage3PathAttribute()
    {
        return $this->image3 ? Storage::disk('public')->url('uploads/aboutUsSection1/' . $this->image3) : null;
    }
    public function getImage4PathAttribute()
    {
        return $this->image4 ? Storage::disk('public')->url('uploads/aboutUsSection1/' . $this->image4) : null;
    }
}
