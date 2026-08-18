<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\SoftDeletes;

class Impact extends Model
{
    use SoftDeletes;
    protected $fillable = ['donation_type_id', 'donation_id', 'title', 'description', 'short_description', 'location', 'primary_image', 'publish_date', 'before_images', 'after_images', 'thankyou_video', 'feedback_video', 'amount', 'is_published', 'published_by_id', 'completion_pdf_url'];
    protected $appends = ['primary_image_path', 'before_images_path', 'after_images_path', 'thankyou_video_path', 'feedback_video_path'];
    protected $casts = [
        'before_images' => 'array',
        'after_images' => 'array',
        'publish_date' => 'date',
        'feedback_video' => 'string',
        'thankyou_video' => 'string',
        'amount' => 'decimal:2',
    ];

    public function getPrimaryImagePathAttribute()
    {
        return $this->primary_image ? Storage::disk('public')->url('uploads/cause_applications/' . $this->primary_image) : null;
    }
    public function getThankyouVideoPathAttribute()
    {
        return $this->thankyou_video ? Storage::disk('public')->url('uploads/cause_applications/videos/' . $this->thankyou_video) : null;
    }
    public function getFeedbackVideoPathAttribute()
    {
        return $this->feedback_video ? Storage::disk('public')->url('uploads/cause_applications/videos/' . $this->feedback_video) : null;
    }
    public function getBeforeImagesPathAttribute()
    {
        if (!$this->before_images) {
            return [];
        }

        return collect($this->before_images)->map(fn($img) => Storage::disk('public')->url('uploads/cause_applications/' . $img));
    }
    public function getAfterImagesPathAttribute()
    {
        if (!$this->after_images) {
            return [];
        }

        return collect($this->after_images)->map(fn($img) => Storage::disk('public')->url('uploads/cause_applications/' . $img));
    }

    public function CauseApplication()
    {
        return $this->belongsTo(CauseApplication::class, 'donation_id', 'id');
    }

    public function project()
    {
        return $this->hasMany(Project::class, 'id', 'donation_id');
    }


}
