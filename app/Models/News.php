<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class News extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'main_banner_news'
    ];

    protected $appends = ['image_path', 'thumbnail_image_path', 'category_names', 'author'];

    public function getAuthorAttribute()
    {
        return $this->authors()->first();
    }

    public function getImagePathAttribute()
    {
        return $this->image ? Storage::disk('public')->url('uploads/news/' . $this->image) : null;
    }

    public function getThumbnailImagePathAttribute()
    {
        return $this->thumbnail_image ? Storage::disk('public')->url('uploads/news/' . $this->thumbnail_image) : null;
    }

    public function getCategoryNamesAttribute()
    {
        return $this->categories->pluck('name')->implode(', ');
    }

    public function categories()
    {
        return $this->belongsToMany(NewsCategory::class, NewsCategoryMap::class, 'news_id', 'category_id');
    }

    public function tags()
    {
        return $this->belongsToMany(NewsTag::class, NewsTagMap::class, 'news_id', 'tag_id');
    }

    public function authors()
    {
        return $this->belongsToMany(NewsAuthor::class, NewsAuthorMap::class, 'news_id', 'author_id');
    }
}
