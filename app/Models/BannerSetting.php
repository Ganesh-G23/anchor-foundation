<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BannerSetting extends Model
{
    use HasFactory;
    protected $fillable = ['cause_id'];

    public function cause()
    {
        return $this->belongsTo(Cause::class);
    }
}
