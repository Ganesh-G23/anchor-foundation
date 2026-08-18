<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookCategory extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'slug', 'seo_title', 'seo_description', 'seo_keywords', 'status'];

    public function books()
    {
        return $this->belongsToMany(Book::class, BookCategoryMap::class, 'category_id', 'book_id');
    }
}
