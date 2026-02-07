<?php

namespace Tests\Feature;

use App\Jobs\EnrichTicketJob;
use App\Models\Ticket;
use App\Services\AI\AIServiceInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AIFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_ai_enrichment_job_processes_successfully(): void
    {
        // Mock the AI service to return predictable data
        $this->mock(AIServiceInterface::class, function ($mock) {
            $mock->shouldReceive('analyze')->once()->andReturn([
                'category' => 'Technical Issue',
                'sentiment' => 'Negative',
                'urgency' => 'High',
                'suggested_reply' => 'Our team is investigating.',
            ]);
        });

        $ticket = Ticket::factory()->create(['status' => 'Open']);

        // Dispatch the job manually to trigger processing
        (new EnrichTicketJob($ticket->id))->handle(app(\App\Services\TicketService::class));

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'category' => 'Technical Issue',
            'sentiment' => 'Negative',
            'urgency' => 'High',
            'suggested_reply' => 'Our team is investigating.',
        ]);
    }
}
