<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProgramPlaylistVideo extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'program_playlist_id',
        'video_id',
        'title',
        'description',
        'thumbnail_url',
        'video_url',
        'duration',
        'view_count',
        'published_at',
        'status',
    ];

    public function programPlaylist()
    {
        return $this->belongsTo(ProgramPlaylist::class, 'program_playlist_id');
    }
}
