<?php

namespace App\Services\AI;

/**
 * AI Service Interface for ticket analysis.
 *
 * Defines the contract for AI services that analyze support tickets.
 * Implementations should not depend on Eloquent models directly.
 *
 * @author Support Ticket System
 *
 * @since 1.0.0
 */
interface AIServiceInterface
{
    /**
     * Analyze the ticket data and return classification data.
     *
     * @param  array{title: string, description: string}  $ticketData  The ticket data to analyze
     * @return array{category: string, sentiment: string, urgency: string, suggested_reply: string}
     */
    public function analyze(array $ticketData): array;

    /**
     * Check if the AI service is available.
     */
    public function isAvailable(): bool;
}
