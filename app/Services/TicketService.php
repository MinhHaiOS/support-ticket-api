<?php

namespace App\Services;

use App\Exceptions\TicketNotFoundException;
use App\Models\Ticket;
use App\Repositories\Contracts\TicketRepositoryInterface;
use App\Services\AI\AIServiceInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class TicketService extends BaseService
{
    public function __construct(private TicketRepositoryInterface $ticketRepo, private AIServiceInterface $aiService)
    {
    }

    /**
     * Create a new ticket and dispatch AI enrichment.
     *
     * @param  array{title: string, description: string}  $data
     */
    public function createTicket(array $data): Ticket
    {
        try {
            /** @var Ticket $ticket */
            $ticket = $this->ticketRepo->create($data);

            dispatch(new \App\Jobs\EnrichTicketJob($ticket->id));

            return $ticket;
        } catch (\Throwable $e) {
            Log::channel('failed_tickets')->error('Failed to create ticket', [
                'data' => $data,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Enrich a ticket with AI-generated data.
     */
    public function enrichTicket(int $ticketId): bool
    {
        $ticket = $this->ticketRepo->find($ticketId);

        if (! $ticket instanceof Ticket) {
            Log::channel('failed_tickets')->error('Ticket not found', ['id' => $ticketId]);

            return false;
        }

        try {
            // Pass only the necessary data to AI service (not the model directly)
            $ticketData = [
                'title' => $ticket->title,
                'description' => $ticket->description,
            ];

            $analysis = $this->aiService->analyze($ticketData);

            $updated = $this->ticketRepo->update($ticketId, [
                'category' => $analysis['category'],
                'sentiment' => $analysis['sentiment'],
                'urgency' => $analysis['urgency'],
                'suggested_reply' => $analysis['suggested_reply'],
            ]);

            // Invalidate cache after successful update
            if ($updated) {
                Cache::forget("ticket.{$ticketId}");
            }

            return $updated;
        } catch (\Throwable $e) {
            Log::channel('failed_tickets')->error('Failed to enrich ticket', [
                'id' => $ticketId,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Get a ticket by ID or throw an exception.
     */
    public function getTicketOrFail(int $id): Ticket
    {
        return Cache::remember("ticket.{$id}", 3600, function () use ($id) {
            $ticket = $this->ticketRepo->find($id);

            if (! $ticket instanceof Ticket) {
                throw new TicketNotFoundException("Ticket not found with ID: {$id}");
            }

            return $ticket;
        });
    }
}
