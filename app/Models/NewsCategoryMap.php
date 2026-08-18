<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NewsCategoryMap extends Model
{
    use SoftDeletes;

    protected $fillable = ['news_id', 'category_id'];

    public function news()
    {
        return $this->belongsTo(News::class);
    }

    public function category()
    {
        return $this->belongsTo(NewsCategory::class);
    }
}
