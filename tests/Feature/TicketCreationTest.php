<?php

namespace Tests\Feature;

use App\Jobs\EnrichTicketJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class TicketCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_can_be_created_with_valid_data(): void
    {
        Queue::fake();

        $data = [
            'title' => 'Cannot access my account',
            'description' => 'I have tried resetting my password but still cannot login.',
        ];

        $response = $this->postJson('/api/v1/tickets', $data);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'id',
                    'title',
                    'description',
                    'status',
                    'created_at',
                    'updated_at',
                ],
            ]);

        $this->assertDatabaseHas('tickets', [
            'title' => 'Cannot access my account',
            'status' => 'Open',
        ]);

        Queue::assertPushed(EnrichTicketJob::class);
    }

    public function test_ticket_creation_fails_with_invalid_data(): void
    {
        $response = $this->postJson('/api/v1/tickets', [
            'title' => '',
            'description' => 'Short',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'description']);
    }
}
