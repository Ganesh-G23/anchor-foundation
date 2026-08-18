<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventTagMap extends Model
{
    use SoftDeletes;

    protected $fillable = ['event_id', 'tag_id'];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function tag()
    {
        return $this->belongsTo(EventTag::class);
    }
}
