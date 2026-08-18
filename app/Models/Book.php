<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    use SoftDeletes;

    protected $fillable = ['title','description','image','author_id', 'slug', 'pdf_file', 'seo_title', 'seo_description', 'seo_keywords', 'status', 'pages_extracted', 'extraction_in_process'];

    protected $appends = ['image_path', 'pdf_file_path'];

    public function getImagePathAttribute()
    {
        return $this->image ? Storage::disk('public')->url('uploads/books/' . $this->image) : null;
    }

    public function getPdfFilePathAttribute()
    {
        return $this->pdf_file ? Storage::disk('public')->url('uploads/books/pdf/' . $this->pdf_file) : null;
    }

    public function categories()
    {
        return $this->belongsToMany(BookCategory::class, BookCategoryMap::class, 'book_id', 'category_id');
    }

    public function tags()
    {
        return $this->belongsToMany(BookTag::class, BookTagMap::class, 'book_id', 'tag_id');
    }

    public function author()
    {
        return $this->belongsTo(BookAuthor::class, 'author_id');
    }

    public function pages()
    {
        return $this->hasMany(BookPage::class, 'book_id');
    }
}
