<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Artisan;

class EnrichTicketJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     *
     * @param int $ticketId
     */
    public function __construct(public int $ticketId)
    {
    }

    /**
     * Execute the job by calling the enrich command.
     */
    public function handle(): void
    {
        Artisan::call('tickets:enrich', [
            'ticketId' => $this->ticketId,
        ]);
    }
}
