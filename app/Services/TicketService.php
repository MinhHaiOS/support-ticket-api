<?php

namespace App\Services;

use App\Models\Ticket;
use App\Repositories\Contracts\TicketRepositoryInterface;
use App\Services\AI\AIServiceInterface;
use Illuminate\Database\Eloquent\Collection;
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

        if (! $ticket || ! $ticket instanceof Ticket) {
            Log::channel('failed_tickets')->error('Ticket not found', ['id' => $ticketId]);

            return false;
        }

        try {
            $analysis = $this->aiService->analyze($ticket);

            return $this->ticketRepo->update($ticketId, [
                'category' => $analysis['category'],
                'sentiment' => $analysis['sentiment'],
                'urgency' => $analysis['urgency'],
                'suggested_reply' => $analysis['suggested_reply'],
            ]);
        } catch (\Throwable $e) {
            Log::channel('failed_tickets')->error('Failed to enrich ticket', [
                'id' => $ticketId,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Get all tickets.
     *
     * @return Collection<int, Ticket>
     */
    public function getAllTickets(): Collection
    {
        /** @var Collection<int, Ticket> */
        return $this->ticketRepo->all();
    }

    /**
     * Get a ticket by ID.
     */
    public function getTicketById(int $id): ?Ticket
    {
        $ticket = $this->ticketRepo->find($id);

        return $ticket instanceof Ticket ? $ticket : null;
    }

    /**
     * Get a ticket by ID or throw an exception.
     *
     * @throws \App\Exceptions\TicketNotFoundException
     */
    public function getTicketOrFail(int $id): Ticket
    {
        return \Illuminate\Support\Facades\Cache::remember("ticket.{$id}", 3600, function () use ($id) {
            $ticket = $this->ticketRepo->find($id);

            if (! $ticket instanceof Ticket) {
                throw new \App\Exceptions\TicketNotFoundException("Ticket not found with ID: {$id}");
            }

            return $ticket;
        });
    }

    /**
     * Update a ticket's status.
     */
    public function updateStatus(int $id, string $status): bool
    {
        return $this->ticketRepo->update($id, ['status' => $status]);
    }
}
