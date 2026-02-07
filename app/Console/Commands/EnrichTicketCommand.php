<?php

namespace App\Console\Commands;

use App\Services\TicketService;
use Illuminate\Console\Command;
use Symfony\Component\Console\Command\Command as CommandAlias;

class EnrichTicketCommand extends Command
{
    protected $signature = 'tickets:enrich {ticketId : The ID of the ticket to enrich}';

    protected $description = 'Enrich a ticket with AI-generated category, sentiment, and suggested reply';

    public function handle(TicketService $ticketService): int
    {
        $ticketId = (int) $this->argument('ticketId');

        $this->info("Enriching ticket #{$ticketId}...");

        $success = $ticketService->enrichTicket($ticketId);

        if ($success) {
            $this->info("Ticket #{$ticketId} enriched successfully.");

            return CommandAlias::SUCCESS;
        }

        $this->error("Failed to enrich ticket #{$ticketId}. Check the failed_tickets log.");

        return CommandAlias::FAILURE;
    }
}
