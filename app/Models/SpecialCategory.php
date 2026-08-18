<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecialCategory extends Model
{
    protected $table = 'special_category';

    function news()
    {
        return $this->hasMany(News::class, 'special_category_id');
    }

}
