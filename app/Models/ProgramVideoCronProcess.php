<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramVideoCronProcess extends Model
{
    protected $fillable = [
        'program_playlist_id',
        'status',
        'last_fetched_at',
    ];

    protected $casts = [
        'last_fetched_at' => 'datetime',
    ];

    public function programPlaylist()
    {
        return $this->belongsTo(ProgramPlaylist::class, 'program_playlist_id');
    }
}
