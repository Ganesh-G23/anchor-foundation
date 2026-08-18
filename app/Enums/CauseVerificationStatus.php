<?php

namespace App\Enums;

enum CauseVerificationStatus: string
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case IN_REVIEW = 'in_review';
    case CLOSED = 'closed';
    case CANCELLED = 'cancelled';
}
