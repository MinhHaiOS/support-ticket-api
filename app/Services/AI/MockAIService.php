<?php

namespace App\Services\AI;

use App\Enums\TicketCategory;
use App\Enums\TicketSentiment;

/**
 * Mock AI Service for ticket analysis.
 *
 * This service provides simulated AI responses for development and testing,
 * or as a fallback when the OpenAI service is unavailable (rate limits, errors).
 * Uses keyword detection and template-based response generation.
 *
 * @author Support Ticket System
 *
 * @since 1.0.0
 */
class MockAIService implements AIServiceInterface
{
    /**
     * Analyze the ticket data using simulated AI logic.
     *
     * Provides realistic, deterministic responses based on ticket content
     * using keyword detection for category and sentiment analysis.
     *
     * @param  array{title: string, description: string}  $ticketData  The ticket data to analyze
     * @return array{category: string, sentiment: string, urgency: string, suggested_reply: string}
     */
    public function analyze(array $ticketData): array
    {
        $combinedText = strtolower($ticketData['title'] . ' ' . $ticketData['description']);

        $category = $this->detectCategory($combinedText);
        $sentiment = $this->detectSentiment($combinedText);

        return [
            'category' => $category,
            'sentiment' => $sentiment,
            'urgency' => $this->detectUrgency($combinedText),
            'suggested_reply' => $this->generateReply($ticketData['title'], $category, $sentiment),
        ];
    }

    /**
     * Check if the mock service is available.
     *
     * @return bool Always returns true as mock service is always available
     */
    public function isAvailable(): bool
    {
        return true;
    }

    /**
     * Detect the category based on keyword matching.
     *
     * @param  string  $text  Combined title and description text
     * @return string The detected category value
     */
    private function detectCategory(string $text): string
    {
        $categoryKeywords = config('ai.category_keywords', []);

        foreach ($categoryKeywords as $categoryValue => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($text, $keyword)) {
                    return $categoryValue;
                }
            }
        }

        return TicketCategory::OTHER->value;
    }

    private function detectSentiment(string $text): string
    {
        $sentimentKeywords = config('ai.sentiment_keywords', []);
        $negativeKeywords = $sentimentKeywords[TicketSentiment::NEGATIVE->value] ?? [];
        $positiveKeywords = $sentimentKeywords[TicketSentiment::POSITIVE->value] ?? [];

        $negativeCount = 0;
        $positiveCount = 0;

        foreach ($negativeKeywords as $word) {
            if (str_contains($text, $word)) {
                $negativeCount++;
            }
        }

        foreach ($positiveKeywords as $word) {
            if (str_contains($text, $word)) {
                $positiveCount++;
            }
        }

        if ($negativeCount > $positiveCount) {
            return TicketSentiment::NEGATIVE->value;
        }
        if ($positiveCount > $negativeCount) {
            return TicketSentiment::POSITIVE->value;
        }

        return TicketSentiment::NEUTRAL->value;
    }

    private function detectUrgency(string $text): string
    {
        $urgencyKeywords = config('ai.urgency_keywords', []);

        foreach ($urgencyKeywords as $urgencyLevel => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($text, $keyword)) {
                    return $urgencyLevel;
                }
            }
        }

        return 'Medium';
    }

    private function generateReply(string $title, string $category, string $sentiment): string
    {
        $templates = config('ai.reply_templates', []);

        $greeting = str_replace('{title}', $title, $templates['greeting'] ?? '');
        $empathy = $templates['empathy'][$sentiment] ?? '';
        $action = $templates['action'][$category]
            ?? $templates['action'][TicketCategory::OTHER->value]
            ?? '';
        $closing = $templates['closing'] ?? '';

        return $greeting . $empathy . $action . $closing;
    }
}
