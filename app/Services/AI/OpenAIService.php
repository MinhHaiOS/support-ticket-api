<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenAIService implements AIServiceInterface
{
    public function analyze(\App\Models\Ticket $ticket): array
    {
        $config = config('ai.openai');
        $prompt = $this->buildPrompt($ticket->title, $ticket->description);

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

            Log::error('OpenAI API error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        } catch (\Throwable $e) {
            Log::error('OpenAI API exception', [
                'message' => $e->getMessage(),
            ]);
        }

        throw new \RuntimeException('Failed to analyze ticket with OpenAI');
    }

    public function isAvailable(): bool
    {
        return ! empty(config('ai.openai.api_key'));
    }

    private function buildPrompt(string $title, string $description): string
    {
        $template = config('ai.prompts.user');

        return str_replace(
            ['{title}', '{description}'],
            [$title, $description],
            $template
        );
    }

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
