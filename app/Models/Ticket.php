<?php

namespace App\Models;

use App\Enums\TicketCategory;
use App\Enums\TicketSentiment;
use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string $description
 * @property TicketStatus|null $status
 * @property TicketCategory|null $category
 * @property TicketSentiment|null $sentiment
 * @property string|null $suggested_reply
 * @property string|null $urgency
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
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
    public function hasAiProcessing(): bool
    {
        return $this->category !== null || $this->sentiment !== null;
    }
}
