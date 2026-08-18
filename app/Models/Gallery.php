<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gallery extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'short_description',
        'status',
    ];

    protected $casts = [
        'status' => 'integer',
    ];

    public function images()
    {
        return $this->hasMany(GalleryImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(GalleryImage::class)->where('is_primary', 1);
    }
}
