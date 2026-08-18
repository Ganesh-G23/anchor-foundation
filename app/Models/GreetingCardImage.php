<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GreetingCardImage extends Model
{
    protected $fillable = ['greeting_card_id', 'small_image', 'large_image'];

    public function greetingCard()
    {
        return $this->belongsTo(GreetingCard::class);
    }
}
