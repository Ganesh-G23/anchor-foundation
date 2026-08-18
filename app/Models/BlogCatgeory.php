<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class BlogCatgeory extends Model
{
    use SoftDeletes;

    protected $appends = ['image_path'];

    public function getImagePathAttribute()
    {
        return $this->image ? Storage::disk('public')->url('uploads/blog/categories/' . $this->image) : null;
    }

    public function blog()
    {
        return $this->belongsToMany(Blogs::class, BlogCategoryMapping::class, 'category_id', 'blog_id');
    }
}
