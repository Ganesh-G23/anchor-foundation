<?php

namespace App\Enums;

enum CauseQuotationStatus: string
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
}
