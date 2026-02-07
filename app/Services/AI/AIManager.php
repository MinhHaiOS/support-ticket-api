<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Log;

class AIManager implements AIServiceInterface
{
    private OpenAIService $openAIService;

    private MockAIService $mockAIService;

    public function __construct(OpenAIService $openAIService, MockAIService $mockAIService)
    {
        $this->openAIService = $openAIService;
        $this->mockAIService = $mockAIService;
    }

    public function analyze(\App\Models\Ticket $ticket): array
    {
        if ($this->openAIService->isAvailable()) {
            try {
                return $this->openAIService->analyze($ticket);
            } catch (\Throwable $e) {
                Log::warning('OpenAI failed, falling back to MockAI', [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $this->mockAIService->analyze($ticket);
    }

    public function isAvailable(): bool
    {
        return $this->openAIService->isAvailable() || $this->mockAIService->isAvailable();
    }
}
