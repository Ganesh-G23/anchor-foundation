<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class OurInitiative extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'uid',
        'title',
        'slug',
        'image',
        'images',
        'short_description',
        'long_description',
        'status',
        'initiative_status',
        'seo_title',
        'seo_description',
        'seo_keywords',
    ];

    protected $casts = [
        'images' => 'array',
        'initiative_status' => 'integer',
        'status' => 'integer',
    ];
    protected $appends = ['image_path', 'images_path'];

    public function getImagePathAttribute()
    {
        return $this->image ? Storage::disk('public')->url('uploads/ourinitiatives/' . $this->image) : null;
    }
    public function getImagesPathAttribute()
    {
        if (!$this->images || !is_array($this->images)) {
            return [];
        }

        return collect($this->images)->map(fn($img) => Storage::disk('public')->url('uploads/ourinitiatives/' . $img))->values();
    }

    public function initiativeexpense()
    {
        return $this->hasMany(InitiativesExpenses::class, 'initiative_id', 'id');
    }

    public function donationutilizations()
    {
        return $this->hasMany(DonationUtilization::class, 'donation_id', 'id')->where('donation_type_id', 2);
    }

    public function project()
    {
        return $this->hasMany(Project::class, 'initiative_id', 'id');
    }

    public function donations()
    {
        return $this->hasMany(Donation::class, 'donation_id', 'id')->where('donation_type_id', 2);
    }
}
