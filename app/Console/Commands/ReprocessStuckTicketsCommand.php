<?php

namespace App\Console\Commands;

use App\Jobs\EnrichTicketJob;
use App\Models\Ticket;
use Illuminate\Console\Command;
use Symfony\Component\Console\Command\Command as CommandAlias;

class ReprocessStuckTicketsCommand extends Command
{
    protected $signature = 'tickets:reprocess-stuck';

    protected $description = 'Reprocess tickets that are missing AI enrichment data';

    public function handle(): int
    {
        $stuckTickets = Ticket::whereNull('category')
            ->orWhereNull('sentiment')
            ->orWhereNull('suggested_reply')
            ->get();

        $count = $stuckTickets->count();

        if ($count === 0) {
            $this->info('No stuck tickets found.');

            return CommandAlias::SUCCESS;
        }

        $this->info("Found {$count} stuck ticket(s). Dispatching enrichment jobs...");

        foreach ($stuckTickets as $ticket) {
            dispatch(new EnrichTicketJob($ticket->id));
            $this->line(" - Dispatched job for ticket #{$ticket->id}");
        }

        $this->info('All enrichment jobs dispatched.');

        return CommandAlias::SUCCESS;
    }
}
