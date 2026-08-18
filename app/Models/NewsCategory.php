<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class NewsCategory extends Model
{
    use SoftDeletes;

    protected $appends = ['image_path'];

    public function getImagePathAttribute()
    {
        return $this->image ? Storage::disk('public')->url('uploads/news/categories/' . $this->image) : null;
    }

    public function news()
    {
        return $this->belongsToMany(News::class, NewsCategoryMap::class, 'category_id', 'news_id');
    }
}
