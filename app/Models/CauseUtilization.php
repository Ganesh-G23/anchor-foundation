<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class CauseUtilization extends Model
{
    use SoftDeletes;
    protected $casts = [
        'attachments' => 'array',
    ];

    public $appends = ['attachments_path'];

    public function cause()
    {
        return $this->belongsTo(CauseApplication::class, 'cause_id');
    }

    public function getAttachmentsPathAttribute()
    {
        if (empty($this->attachments) || !is_array($this->attachments)) {
            return [];
        }

        return array_map(function ($attachment) {
            return Storage::disk('public')->url('uploads/cause_utilizations/' . $attachment); 
        }, $this->attachments);
    }
}
