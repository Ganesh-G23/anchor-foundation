<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class GalleryImage extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'gallery_id',
        'image',
        'short_description',
        'is_primary',
    ];

    protected $casts = [
        'is_primary' => 'integer',
    ];

    public $appends = ['image_path', 'thumbnail_path'];

    public function gallery()
    {
        return $this->belongsTo(Gallery::class);
    }

    public function getImagePathAttribute()
    {
        return $this->image ? Storage::disk('public')->url('uploads/galleries/' . $this->image) : null;
    }

    public function getThumbnailPathAttribute()
    {
        return $this->image ? Storage::disk('public')->url('uploads/galleries/thumbnail/' . $this->image) : null;
    }
}
