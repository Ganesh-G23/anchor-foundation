<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class EntityBankAccount extends Model
{
    protected $fillable = [
        'entity_registration_id',
        'bank_name',
        'account_number',
        'ifsc_code',
        'account_holder_name',
        'branch_name',
        'cancelled_cheque_document',
        'cancelled_cheque_document_number',
        'bank_verification_status_id',
        'bank_approved_by',
        'bank_approved_at',
        'comment',
    ];

    protected $appends = [
        'cancelled_cheque_document_path',
    ];

    public function getCancelledChequeDocumentPathAttribute()
    {
        return $this->cancelled_cheque_document ? Storage::disk('public')->url('uploads/entity-documents/' . $this->cancelled_cheque_document) : null;
    }

    // Relationships
    public function entityRegistration()
    {
        return $this->belongsTo(EntityRegistration::class);
    }

    public function bankStatus()
    {
        return $this->belongsTo(BankStatus::class, 'bank_verification_status_id');
    }
}
