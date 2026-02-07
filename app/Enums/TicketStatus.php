<?php

namespace App\Enums;

enum TicketStatus: string
{
    case OPEN = 'Open';
    case RESOLVED = 'Resolved';

    public function displayText(): string
    {
        return $this->value;
    }
}
