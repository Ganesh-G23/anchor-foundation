<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Partner extends Model
{
    use SoftDeletes;

    protected $appends = ['logo_path'];

    public function getLogoPathAttribute()
    {
        return $this->logo ? Storage::disk('public')->url('uploads/partners/' . $this->logo) : null;
    }
}
