<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectCategory extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'slug', 'seo_title', 'seo_description', 'seo_keywords', 'status'];
}
