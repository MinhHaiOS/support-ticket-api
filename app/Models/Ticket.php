<?php

namespace App\Models;

use App\Enums\TicketCategory;
use App\Enums\TicketSentiment;
use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
        'category',
        'sentiment',
        'suggested_reply',
        'urgency',
    ];

    protected $casts = [
        'status' => TicketStatus::class ,
        'category' => TicketCategory::class ,
        'sentiment' => TicketSentiment::class ,
    ];
}
