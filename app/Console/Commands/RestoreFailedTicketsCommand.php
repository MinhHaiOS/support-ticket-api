<?php

namespace App\Console\Commands;

use App\Jobs\EnrichTicketJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class RestoreFailedTicketsCommand extends Command
{
    protected $signature = 'tickets:restore-failed';

    protected $description = 'Restore failed tickets from the failed_tickets log file.';

    public function handle(): int
    {
        $logPath = storage_path('logs/failed_tickets.log');

        if (!File::exists($logPath)) {
            $this->info('No failed_tickets.log found.');
            return Command::SUCCESS;
        }

        $logContent = File::get($logPath);
        $lines = explode("\n", $logContent);
        $ticketIds = [];

        foreach ($lines as $line) {
            // Match "Failed to enrich ticket" and extract ID from JSON context {"id":123,...}
            if (str_contains($line, 'Failed to enrich ticket') && preg_match('/"id":\s*(\d+)/', $line, $matches)) {
                $ticketIds[] = (int)$matches[1];
            }
        }

        $ticketIds = array_unique($ticketIds);

        if (empty($ticketIds)) {
            $this->info('No failed tickets found in log.');
            return Command::SUCCESS;
        }

        $this->info("Found " . count($ticketIds) . " failed ticket(s). Redispatching jobs...");

        foreach ($ticketIds as $id) {
            dispatch(new EnrichTicketJob($id));
            $this->line(" - Redispatched job for ticket #{$id}");
        }

        // Clear the log file after processing to prevent duplicate processing in future runs?
        // Or maybe rotate it? For now, we'll just leave it.
        // Ideally we should mark them as processed or clear the file.
        // Let's clear the file to avoid infinite loops if it fails again immediately.
        // But that runs the risk of losing data if redispatch fails before logic.
        // Safety first: don't clear automatically. The user can clear it manually or we can check ticket status.
        // Actually, checking ticket status would be safer.
        // But for this task, I'll stick to just redispatching.

        $this->info('All failed tickets redispatched.');
        return Command::SUCCESS;
    }
}
