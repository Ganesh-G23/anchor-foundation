<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uid',
        'initiative_id',
        'project_category_id',
        'title',
        'sub_title',
        'slug',
        'description',
        'before_project_images',
        'after_project_images',
        'thumbnail_images',
        'thambnail_image',
        'primary_image',
        'entity_name',
        'entity_pan_no',
        'entity_registration_number',
        'bank_name',
        'branch_name',
        'ifsc_code',
        'location',
        'pdf_file',
        'thankyou_video',
        'feedback_video',
        'status',
        'utilized_amount',
        'remaining_amount',
        'raised_amount',
        'is_completed',
        'is_closed',
        'budget',
        'start_date',
    ];

    protected $casts = [
        'before_project_images' => 'array',
        'after_project_images' => 'array',
        'thumbnail_images' => 'array',
        'status' => 'integer',
        'project_category_id' => 'integer',
    ];

    protected $appends = ['before_project_images_path', 'thumbnail_images_path', 'thambnail_image_path', 'after_project_images_path'];


    public function projectcategory()
    {
        return $this->belongsTo(ProjectCategory::class, 'project_category_id');
    }

    public function getBeforeProjectImagesPathAttribute()
    {
        if (!$this->before_project_images) {
            return [];
        }

        return collect($this->before_project_images)->map(fn($img) => Storage::disk('public')->url('uploads/projects/' . $img));
    }

    public function getAfterProjectImagesPathAttribute()
    {
        if (!$this->after_project_images) {
            return [];
        }

        return collect($this->after_project_images)->map(fn($img) => Storage::disk('public')->url('uploads/projects/' . $img));
    }

    public function getThumbnailImagesPathAttribute()
    {
        if (!$this->thumbnail_images) {
            return [];
        }

        return collect($this->thumbnail_images)->map(fn ($img) => Storage::disk('public')->url('uploads/projects/' . $img));
    }

    public function getThambnailImagePathAttribute()
    {
        return $this->thambnail_image ? Storage::disk('public')->url('uploads/projects/' . $this->thambnail_image) : null;
    }

    
}
