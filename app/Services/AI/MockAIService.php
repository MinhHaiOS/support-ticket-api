<?php

namespace App\Services\AI;

use App\Enums\TicketCategory;
use App\Enums\TicketSentiment;

class MockAIService implements AIServiceInterface
{
    /**
     * Analyze the ticket using simulated AI logic.
     * This provides realistic, deterministic responses based on ticket content.
     */
    public function analyze(\App\Models\Ticket $ticket): array
    {
        $combinedText = strtolower($ticket->title . ' ' . $ticket->description);

        $category = $this->detectCategory($combinedText);
        $sentiment = $this->detectSentiment($combinedText);

        return [
            'category' => $category,
            'sentiment' => $sentiment,
            'urgency' => $this->detectUrgency($combinedText),
            'suggested_reply' => $this->generateReply($ticket->title, $category, $sentiment),
        ];
    }

    public function isAvailable(): bool
    {
        return true;
    }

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
