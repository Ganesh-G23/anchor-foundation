<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class NewsAuthor extends Model
{
    use SoftDeletes;

    protected $appends = ['image_path'];

    public function getImagePathAttribute()
    {
        return $this->image ? Storage::disk('public')->url('uploads/news/authors/' . $this->image) : null;
    }
}
