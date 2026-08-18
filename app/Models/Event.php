<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    use SoftDeletes;

    protected $table = 'events';

    protected $fillable = [
        'title',
        'slug',
        'location',
        'venue',
        'short_desc',
        'description',
        'from_date',
        'to_date',
        'images',
        'thumbnail_image',
        'status'
    ];

    protected $casts = [
        'images' => 'array',
    ];

    protected $appends = ['thumbnail_image_path', 'images_path'];

    public function getThumbnailImagePathAttribute()
    {
        return $this->thumbnail_image ? Storage::disk('public')->url('uploads/events/' . $this->thumbnail_image) : null;
    }

    public function categories()
    {
        return $this->belongsToMany(EventCategory::class, EventCategoryMap::class, 'event_id', 'category_id');
    }

    public function tags()
    {
        return $this->belongsToMany(EventTag::class, EventTagMap::class, 'event_id', 'tag_id');
    }

    public function donations()
    {
        return $this->hasMany(Donation::class, 'donation_id', 'id');
    }

    public function getImagesPathAttribute()
    {
        if (!$this->images || !is_array($this->images)) {
            return [];
        }

        return collect($this->images)->map(fn($img) => Storage::disk('public')->url('uploads/events/' . $img))->values();
    }

    
}
