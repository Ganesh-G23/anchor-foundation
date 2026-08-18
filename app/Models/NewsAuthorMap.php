<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NewsAuthorMap extends Model
{
    use SoftDeletes;

    protected $fillable = ['news_id', 'author_id'];

    public function news()
    {
        return $this->belongsTo(News::class);
    }

    public function author()
    {
        return $this->belongsTo(NewsAuthor::class);
    }
}
