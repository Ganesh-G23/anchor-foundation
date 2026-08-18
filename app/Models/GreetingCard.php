<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GreetingCard extends Model
{
    protected $fillable = [
        'category',
        'message',
        'small_image',
        'large_image',
    ];

    // ✅ Add this function to establish the one-to-many relationship
    public function images()
    {
        return $this->hasMany(GreetingCardImage::class, 'greeting_card_id');
    }
}
