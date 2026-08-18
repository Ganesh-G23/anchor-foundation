<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Blogs extends Model
{
    use SoftDeletes;

    protected $appends = ['image_path', 'thumbnail_image_path', 'category_names'];

    public function getImagePathAttribute()
    {
        return $this->image ? Storage::disk('public')->url('uploads/blog/' . $this->image) : null;
    }

    public function getCategoryNamesAttribute()
    {
        return $this->categories->pluck('name')->implode(', ');
    }

    public function categories()
    {
        return $this->belongsToMany(BlogCatgeory::class, BlogCategoryMapping::class, 'blog_id', 'category_id');
    }

    public function tags()
    {
        return $this->belongsToMany(BlogsTag::class, BlogTagMapping::class, 'blog_id', 'tag_id');
    }

    public function getThumbnailImagePathAttribute()
    {
        return $this->thumbnail_image ? Storage::disk('public')->url('uploads/blog/' . $this->thumbnail_image) : null;
    }
}
