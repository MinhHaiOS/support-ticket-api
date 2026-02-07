<?php

namespace App\Services\AI;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * OpenAI Service for ticket analysis.
 *
 * This service integrates with the OpenAI API to analyze support tickets
 * and generate categorization, sentiment analysis, and suggested replies.
 * Falls back to MockAIService when unavailable or on rate limit errors.
 *
 * @author Support Ticket System
 *
 * @since 1.0.0
 */
class OpenAIService implements AIServiceInterface
{
    /**
     * Analyze ticket data using OpenAI API.
     *
     * @param  array{title: string, description: string}  $ticketData  The ticket data to analyze
     * @return array{category: string, sentiment: string, urgency: string, suggested_reply: string}
     *
     * @throws \RuntimeException When API call fails
     */
    public function analyze(array $ticketData): array
    {
        $config = config('ai.openai');
        $prompt = $this->buildPrompt($ticketData['title'], $ticketData['description']);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $config['api_key'],
                'Content-Type' => 'application/json',
            ])->timeout($config['timeout'])->post($config['base_url'] . '/chat/completions', [
                'model' => $config['model'],
                'messages' => [
                    ['role' => 'system', 'content' => config('ai.prompts.system')],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'temperature' => $config['temperature'],
            ]);

            if ($response->successful()) {
                $content = $response->json('choices.0.message.content');

                return $this->parseResponse($content);
            }

            // Handle rate limiting (429) - throw specific exception for fallback
            if ($response->status() === 429) {
                Log::warning('OpenAI rate limit exceeded (429)', [
                    'status' => $response->status(),
                    'retry_after' => $response->header('Retry-After'),
                ]);
                throw new \RuntimeException('OpenAI rate limit exceeded');
            }

            // Handle other API errors
            Log::error('OpenAI API error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new \RuntimeException('OpenAI API returned error: ' . $response->status());
        } catch (RequestException $e) {
            Log::error('OpenAI API request exception', [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
            ]);
            throw new \RuntimeException('OpenAI request failed: ' . $e->getMessage());
        } catch (\Throwable $e) {
            // Re-throw RuntimeException (our own exceptions)
            if ($e instanceof \RuntimeException) {
                throw $e;
            }

            Log::error('OpenAI API unexpected exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw new \RuntimeException('Failed to analyze ticket with OpenAI: ' . $e->getMessage());
        }
    }

    /**
     * Check if the OpenAI service is available.
     *
     * @return bool True if API key is configured
     */
    public function isAvailable(): bool
    {
        return ! empty(config('ai.openai.api_key'));
    }

    /**
     * Build the prompt for ticket analysis.
     *
     * @param  string  $title  Ticket title
     * @param  string  $description  Ticket description
     * @return string The formatted prompt
     */
    private function buildPrompt(string $title, string $description): string
    {
        $template = config('ai.prompts.user');

        return str_replace(
            ['{title}', '{description}'],
            [$title, $description],
            $template
        );
    }

    /**
     * Parse the JSON response from OpenAI.
     *
     * @param  string  $content  The raw response content
     * @return array{category: string, sentiment: string, urgency: string, suggested_reply: string}
     *
     * @throws \RuntimeException If response is not valid JSON
     */
    private function parseResponse(string $content): array
    {
        $decoded = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
            throw new \RuntimeException('Invalid JSON response from OpenAI');
        }

        return [
            'category' => $decoded['category'] ?? 'Other',
            'sentiment' => $decoded['sentiment'] ?? 'Neutral',
            'urgency' => $decoded['urgency'] ?? 'Medium',
            'suggested_reply' => $decoded['suggested_reply'] ?? '',
        ];
    }
}
