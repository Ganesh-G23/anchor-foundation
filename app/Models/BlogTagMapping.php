<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogTagMapping extends Model
{
    use SoftDeletes;

    protected $fillable = ['blog_id', 'tag_id'];

    public function blog()
    {
        return $this->belongsTo(Blogs::class);
    }

    public function tag()
    {
        return $this->belongsTo(BlogsTag::class);
    }
}
