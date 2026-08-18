<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class ProgramPlaylist extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'playlist_id',
        'description',
        'status',
        'image',
    ];

    protected $appends = ['image_path'];

    public function videos()
    {
        return $this->hasMany(ProgramPlaylistVideo::class, 'program_playlist_id');
    }

    public function getImagePathAttribute()
    {
        return $this->attributes['image'] ? Storage::disk('public')->url('uploads/program/' . $this->attributes['image']) : null;
    }
}
