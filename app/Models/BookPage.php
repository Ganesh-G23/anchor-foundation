<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class BookPage extends Model
{
    use SoftDeletes;

    protected $fillable = ['book_id', 'page_number', 'page_file'];

    protected $appends = ['page_file_path'];

    public function getPageFilePathAttribute()
    {
        return $this->page_file ? Storage::disk('public')->url($this->page_file) : null;
    }
}
