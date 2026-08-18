<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class InitiativesExpenses extends Model
{
    use SoftDeletes;

    protected $casts = [
        'documents' => 'array',
    ];

    public $appends = ['documents_path'];

    public function getDocumentsPathAttribute()
    {
        if (empty($this->documents) || !is_array($this->documents)) {
            return [];
        }

        return array_map(function ($document) {
            return Storage::disk('public')->url('uploads/initiativesexpense/' . $document);
        }, $this->documents);
    }

    public function initiative()
    {
        return $this->belongsTo(OurInitiative::class, 'initiative_id', 'id');
    }
    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id', 'id');
    }
}
