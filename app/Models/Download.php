<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Download extends Model
{
    use SoftDeletes;
    protected $fillable = ['title', 'file', 'image', 'download_category_id', 'status'];

    protected $appends = ['file_path', 'image_path'];

    public function downloadCategory()
    {
        return $this->belongsTo(DownloadCategory::class);
    }

    public function getFilePathAttribute()
    {
        return $this->file ? Storage::disk('public')->url('uploads/downloads/' . $this->file) : null;
    }

    public function getImagePathAttribute()
    {
        return $this->image ? Storage::disk('public')->url('uploads/downloads/' . $this->image) : null;
    }
}
