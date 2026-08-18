<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class CauseCategory extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'description', 'icon', 'show_on_home', 'seo_title', 'seo_description', 'seo_keywords', 'status', 'sort_order'];

    protected $appends = ['icon_path'];

    public function getIconPathAttribute()
    {
        return $this->icon ? Storage::disk('public')->url('uploads/cause_categories/' . $this->icon) : null;
    }
}
