<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class CauseApplicationQuotation extends Model
{
    use SoftDeletes;
    protected $casts = [
        'attachments' => 'array',
    ];

    public $appends = ['attachments_path'];
    protected $fillable = ['cause_application_id', 'provider_name', 'amount', 'contact_number', 'status','verified_by','attachments'];

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
    public function getAttachmentsPathAttribute()
    {
        if (!$this->attachments) {
            return [];
        }
        return collect($this->attachments)->map(fn($attachment) => Storage::disk('public')->url('uploads/cause_applications/quotations/' . $attachment));
    }
}
