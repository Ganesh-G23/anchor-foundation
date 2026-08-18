<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Banner extends Model
{
    use SoftDeletes;

    protected $appends = ['file_path', 'thumbnail_path'];

    public function getFilePathAttribute()
    {
        return $this->file ? Storage::disk('public')->url('uploads/banner/' . $this->file) : null;
    }

    public function getThumbnailPathAttribute()
    {
        return $this->file ? Storage::disk('public')->url('uploads/banner/thumbnail/' . $this->file) : null;
    }

    public function bannerType()
    {
        return $this->belongsTo(BannerType::class, 'banner_type_id');
    }
}
