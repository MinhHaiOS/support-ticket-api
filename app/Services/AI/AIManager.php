<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Log;

/**
 * AI Manager Service.
 *
 * This service manages AI provider selection and implements fallback logic.
 * When OpenAI is available and functioning, it is used as the primary provider.
 * On failure (including 429 rate limits), the system falls back to MockAIService.
 *
 * @author Support Ticket System
 *
 * @since 1.0.0
 */
class AIManager implements AIServiceInterface
{
    /**
     * The OpenAI service instance.
     */
    private OpenAIService $openAIService;

    /**
     * The Mock AI service instance (fallback).
     */
    private MockAIService $mockAIService;

    /**
     * Create a new AI Manager instance.
     *
     * @param  OpenAIService  $openAIService  The OpenAI service
     * @param  MockAIService  $mockAIService  The Mock AI service for fallback
     */
    public function __construct(OpenAIService $openAIService, MockAIService $mockAIService)
    {
        $this->openAIService = $openAIService;
        $this->mockAIService = $mockAIService;
    }

    /**
     * Analyze ticket data using the appropriate AI provider.
     *
     * Attempts to use OpenAI first if available. On any failure (including
     * rate limits, network errors, or API errors), falls back to MockAIService.
     *
     * @param  array{title: string, description: string}  $ticketData  The ticket data to analyze
     * @return array{category: string, sentiment: string, urgency: string, suggested_reply: string}
     */
    public function analyze(array $ticketData): array
    {
        if ($this->openAIService->isAvailable()) {
            try {
                return $this->openAIService->analyze($ticketData);
            } catch (\Throwable $e) {
                Log::warning('OpenAI failed, falling back to MockAI', [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $this->mockAIService->analyze($ticketData);
    }

    /**
     * Check if any AI service is available.
     *
     * @return bool True if either OpenAI or Mock service is available
     */
    public function isAvailable(): bool
    {
        return $this->openAIService->isAvailable() || $this->mockAIService->isAvailable();
    }
}
