<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempEntityRegistration extends Model
{
    protected $fillable = [
        'session_token',
        'entity_type_id',
        'organization_type_id',
        'name',
        'mobile',
        'email',
        'email_verified',
        'mobile_verified',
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
        'bank_name',
        'account_number',
        'account_holder_name',
        'ifsc_code',
        'branch_name',
        'cancelled_cheque_document',
        'emergency_category_id',
        'current_step',
    ];
}
