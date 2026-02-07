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

    public function analyzeTicket(string $title, string $description): array
    {
        if ($this->openAIService->isAvailable()) {
            try {
                return $this->openAIService->analyzeTicket($title, $description);
            } catch (\Throwable $e) {
                Log::warning('OpenAI failed, falling back to MockAI', [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $this->mockAIService->analyzeTicket($title, $description);
    }

    public function isAvailable(): bool
    {
        return $this->openAIService->isAvailable() || $this->mockAIService->isAvailable();
    }
}
