<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NewsTagMap extends Model
{
    use SoftDeletes;

    protected $fillable = ['news_id', 'tag_id'];

    public function news()
    {
        return $this->belongsTo(News::class);
    }

    public function tag()
    {
        return $this->belongsTo(NewsTag::class);
    }
}
