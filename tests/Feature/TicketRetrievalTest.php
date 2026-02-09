<?php

namespace Tests\Feature;

use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketRetrievalTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_retrieval_returns_correct_structure(): void
    {
        $ticket = Ticket::factory()->create();

        $response = $this->getJson("/api/v1/tickets/{$ticket->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $ticket->id,
                    'title' => $ticket->title,
                    'status' => $ticket->status->value, // Assuming Enum
                ],
            ]);
    }

    public function test_ticket_retrieval_returns_404_for_non_existent_id(): void
    {
        $response = $this->getJson('/api/v1/tickets/99999');

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Ticket not found with ID: 99999',
            ]);
    }

    public function test_ticket_retrieval_caches_response(): void
    {
        $ticket = Ticket::factory()->create();

        \Illuminate\Support\Facades\Cache::shouldReceive('remember')
            ->once()
            ->with("ticket.{$ticket->id}", 3600, \Closure::class)
            ->andReturn($ticket);

        $this->getJson("/api/v1/tickets/{$ticket->id}");
    }
}
