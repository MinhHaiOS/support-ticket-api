<?php

namespace App\Http\Resources;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Ticket
 */
class TicketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $response = [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status?->value,
            'status_message' => $this->status?->displayText(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];

        // Only include AI fields if ticket has been processed
        if ($this->resource instanceof Ticket && $this->resource->hasAiProcessing()) {
            $response['category'] = $this->category?->value;
            $response['sentiment'] = $this->sentiment?->value;
            $response['suggested_reply'] = $this->suggested_reply;
            $response['urgency'] = $this->urgency;
        }

        return $response;
    }
}
