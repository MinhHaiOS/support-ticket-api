<?php

namespace App\Enums;

enum TicketCategory: string
{
    case TECHNICAL = 'Technical Issue';
    case BILLING = 'Billing';
    case GENERAL = 'General Inquiry';
    case FEATURE = 'Feature Request';
    case OTHER = 'Other';
}
