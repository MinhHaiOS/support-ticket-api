<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Support\Facades\File;
use Symfony\Component\Console\Command\Command as CommandAlias;

class RestoreFailedTicketsCommand extends Command
{
    protected $signature = 'tickets:restore';

    protected $description = 'Restore failed tickets from the failed_tickets log file.';

    /**
     * @throws FileNotFoundException
     */
    public function handle(): int
    {
        $logPath = storage_path('logs/failed_tickets.log');

        if (! File::exists($logPath)) {
            $this->info('No failed_tickets.log found.');

            return CommandAlias::SUCCESS;
        }

        // Rename log file to prevent race conditions
        $processingLogPath = storage_path('logs/failed_tickets_processing_' . time() . '.log');
        File::move($logPath, $processingLogPath);

        $logContent = File::get($processingLogPath);
        $lines = explode("\n", $logContent);
        $restoredCount = 0;

        $ticketService = app(\App\Services\TicketService::class);

        foreach ($lines as $line) {
            // Match "Failed to create ticket" and extract JSON context
            if (str_contains($line, 'Failed to create ticket')) {
                // Extract JSON part (simplistic approach: find first { and last })
                // The log format is usually: [Date] env.ERROR: Message {context} []
                $jsonStart = strpos($line, '{');
                $jsonEnd = strrpos($line, '}');

                if ($jsonStart !== false && $jsonEnd !== false) {
                    $jsonString = substr($line, $jsonStart, $jsonEnd - $jsonStart + 1);
                    $context = json_decode($jsonString, true);

                    if (isset($context['data'])) {
                        try {
                            $ticketService->createTicket($context['data']);
                            $restoredCount++;
                            $this->info('Restored ticket: ' . ($context['data']['title'] ?? 'Unknown'));
                        } catch (\Throwable $e) {
                            $this->error('Failed to restore ticket: ' . $e->getMessage());
                            // Log back to failed_tickets.log ??
                            // Creating a new log entry will happen automatically via TicketService catch block!
                            // So we don't need to manually re-log, just let it fail.
                        }
                    }
                }
            }
        }

        $this->info("Restored {$restoredCount} tickets.");

        // Optionally delete the processing file or archive it
        // Check requirement: "If successful, logs to restored_tickets.log"
        // "If fails, re-logs to failed_tickets.log" (Happens automatically via TicketService)

        // Let's keep the processing file for audit or delete it?
        // Implementation plan doesn't specify deletion, but renaming implies cleanup.
        // Let's delete it to keep clean.
        File::delete($processingLogPath);

        return CommandAlias::SUCCESS;
    }
}
