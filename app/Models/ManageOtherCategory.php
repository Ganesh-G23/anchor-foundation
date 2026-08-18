<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManageOtherCategory extends Model
{
    protected $fillable = ['name', 'alias', 'icon','bgcolor','textcolor', 'seo_title', 'seo_description','seo_keywords'];
}
