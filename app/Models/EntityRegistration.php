<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

class EntityRegistration extends Authenticatable
{
    use SoftDeletes, Notifiable, HasApiTokens;

    protected $fillable = [
        'uid',
        'entity_type_id',
        'organization_type_id',
        'name',
        'mobile',
        'email',
        'email_verified',
        'mobile_verified',
        'entity_logo',
        'entity_description',
        'id_proof_type_id',
        'id_proof_document',
        'id_proof_document_number',
        'age_proof_type_id',
        'age_proof_document',
        'age_proof_document_number',
        'dob',
        'address_proof_type_id',
        'address_proof_document',
        'address_proof_document_number',
        'address',
        'pincode',
        'area',
        'city',
        'state',
        'authorized_signatory_name',
        'authorized_signatory_pan_number',
        'authorized_signatory_pan_document',
        'organization_name',
        'organization_pan_document',
        'organization_pan_number',
        'incorporation_document',
        'incorporation_document_number',
        'incorporation_date',
        'aoa_moa_deed_document',
        'aoa_moa_deed_document_number',
        'emergency_category_id',
        'current_step',
        'verification_status',
        'entity_registration_status_id',
        'rejection_reason',
        'approved_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
        'comment',
        'document_verification_status_id',
        'document_approved_by',
        'document_approved_at',
    ];

    protected $casts = [
        'email_verified' => 'boolean',
        'mobile_verified' => 'boolean',
        'date_of_incorporation' => 'date',
        'approved_at' => 'datetime',
    ];

    protected $appends = [
        'id_proof_path',
        'age_proof_path',
        'address_proof_path',
        'organization_pan_path',
        'incorporation_document_path',
        'aoa_moa_deed_document_path',
        'authorized_signatory_pan_document_path',
        'organization_pan_document_path',
        'entity_logo_path',
    ];

    public function getEntityLogoPathAttribute()
    {
        return $this->entity_logo ? Storage::disk('public')->url('uploads/entity-documents/' . $this->entity_logo) : null;
    }

    public function getIdProofPathAttribute()
    {
        return $this->id_proof_document ? Storage::disk('public')->url('uploads/entity-documents/' . $this->id_proof_document) : null;
    }

    public function getAgeProofPathAttribute()
    {
        return $this->age_proof_document ? Storage::disk('public')->url('uploads/entity-documents/' . $this->age_proof_document) : null;
    }

    public function getAddressProofPathAttribute()
    {
        return $this->address_proof_document ? Storage::disk('public')->url('uploads/entity-documents/' . $this->address_proof_document) : null;
    }

    public function getOrganizationPanPathAttribute()
    {
        return $this->organization_pan_document ? Storage::disk('public')->url('uploads/entity-documents/' . $this->organization_pan_document) : null;
    }

    public function getIncorporationDocumentPathAttribute()
    {
        return $this->incorporation_document ? Storage::disk('public')->url('uploads/entity-documents/' . $this->incorporation_document) : null;
    }

    public function getAoaMoaDeedDocumentPathAttribute()
    {
        return $this->aoa_moa_deed_document ? Storage::disk('public')->url('uploads/entity-documents/' . $this->aoa_moa_deed_document) : null;
    }

    public function getCancelledChequeDocumentPathAttribute()
    {
        return $this->cancelled_cheque_document ? Storage::disk('public')->url('uploads/entity-documents/' . $this->cancelled_cheque_document) : null;
    }

    public function getAuthorizedSignatoryPanDocumentPathAttribute()
    {
        return $this->authorized_signatory_pan_document ? Storage::disk('public')->url('uploads/entity-documents/' . $this->authorized_signatory_pan_document) : null;
    }

    public function getOrganizationPanDocumentPathAttribute()
    {
        return $this->organization_pan_document ? Storage::disk('public')->url('uploads/entity-documents/' . $this->organization_pan_document) : null;
    }

    // Relationships
    public function entityType()
    {
        return $this->belongsTo(EntityType::class);
    }

    public function organizationType()
    {
        return $this->belongsTo(OrganizationType::class);
    }

    public function entityEmergencyCategory()
    {
        return $this->belongsTo(EmergencyCategory::class, 'emergency_category_id');
    }

    public function bankAccount()
    {
        return $this->hasOne(EntityBankAccount::class);
    }

    public function entityCauseCategories()
    {
        return $this->hasMany(EntityCauseCategory::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function entityRegistrationStatus()
    {
        return $this->belongsTo(EntityRegistrationStatus::class);
    }

    public function documentVerificationStatus()
    {
        return $this->belongsTo(DocumentStatus::class, 'document_verification_status_id');
    }

    public function idProofType()
    {
        return $this->belongsTo(DocumentType::class, 'id_proof_type_id');
    }

    public function ageProofType()
    {
        return $this->belongsTo(DocumentType::class, 'age_proof_type_id');
    }

    public function addressProofType()
    {
        return $this->belongsTo(DocumentType::class, 'address_proof_type_id');
    }

    public function causeApplications()
    {
        return $this->hasMany(CauseApplication::class, 'entity_registration_id');
    }

}
