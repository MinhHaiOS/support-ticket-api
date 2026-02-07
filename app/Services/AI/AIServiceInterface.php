<?php

namespace App\Services\AI;

interface AIServiceInterface
{
    /**
     * Analyze the ticket and return classification data.
     *
     * @param string $title
     * @param string $description
     * @return array{category: string, sentiment: string, urgency: string, suggested_reply: string}
     */
    public function analyzeTicket(string $title, string $description): array;

    /**
     * Check if the AI service is available.
     *
     * @return bool
     */
    public function isAvailable(): bool;
}
