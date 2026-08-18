<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cause extends Model
{
    protected $fillable = [
        'name', 'mobile', 'address', 'city', 'title', 'slug', 'image','hospital_name','hospital_city','ailment','relationship','gender','age','benefit_to','docs',
        'content', 'short_desc', 'status', 'category', 'goal', 'raised_amount','video_id',
        'created_by_admin', 'created_by_needy', 'approved_by', 'is_approved','is_urgent','is_featured'
    ];

    // Define relationships
    public function adminCreator()
    {
        return $this->belongsTo(User::class, 'created_by_admin');
    }

    public function needyCreator()
    {
        return $this->belongsTo(UserProfile::class, 'created_by_needy');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
