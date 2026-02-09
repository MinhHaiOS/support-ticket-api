<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Exceptions\TicketNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Resources\TicketResource;
use App\Services\TicketService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use OpenApi\Attributes as OA;

/**
 * Controller for ticket API endpoints.
 *
 * This controller is kept thin - all business logic is delegated
 * to the TicketService.
 *
 * @author Support Ticket System
 *
 * @since 1.0.0
 *
 * @phpcs:disable Generic.Files.LineLength.TooLong
 */
#[OA\Tag(name: 'Tickets', description: 'Support ticket operations')]
class TicketController extends Controller
{
    use ApiResponse;

    /**
     * Create a new controller instance.
     *
     * @param  TicketService  $ticketService  The ticket service
     */
    public function __construct(
        private readonly TicketService $ticketService,
    ) {
    }

    /**
     * Create a new support ticket.
     *
     * Creates a ticket and immediately processes it with AI to enrich
     * the ticket data with category, sentiment, and suggested reply.
     *
     * @throws \Throwable
     */
    #[OA\Post(
        path: '/api/v1/tickets',
        operationId: 'createTicket',
        summary: 'Create a new support ticket',
        description: 'Creates a new support ticket and processes it with AI to enrich the data.',
        tags: ['Tickets'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['title', 'description'],
                properties: [
                    new OA\Property(
                        property: 'title',
                        type: 'string',
                        minLength: 3,
                        maxLength: 255,
                        example: 'Cannot login to my account'
                    ),
                    new OA\Property(
                        property: 'description',
                        type: 'string',
                        minLength: 10,
                        maxLength: 10000,
                        example: 'I have been trying to login for the past hour.'
                    ),
                ],
            ),
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Ticket created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Ticket created successfully.'
                        ),
                        new OA\Property(
                            property: 'data',
                            ref: '#/components/schemas/TicketResponse'
                        ),
                    ],
                ),
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Validation failed'
                        ),
                        new OA\Property(property: 'errors', type: 'object'),
                    ],
                ),
            ),
            new OA\Response(response: 429, description: 'Too many requests'),
            new OA\Response(response: 500, description: 'Server error'),
        ],
    )]
    public function store(StoreTicketRequest $request): JsonResponse
    {
        // Validation is done in StoreTicketRequest before reaching here
        $ticket = $this->ticketService->createTicket($request->validated());

        Log::info('Ticket created with AI enrichment', ['ticket_id' => $ticket->id]);

        return $this->successResponse(new TicketResource($ticket), 'Ticket created successfully.', 201);
    }

    /**
     * Get a ticket by ID.
     *
     * Returns the ticket details including AI enrichment data if available.
     */
    #[OA\Get(
        path: '/api/v1/tickets/{id}',
        operationId: 'getTicket',
        summary: 'Get a ticket by ID',
        description: 'Retrieves a support ticket with its AI enrichment data.',
        tags: ['Tickets'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Ticket ID',
                schema: new OA\Schema(type: 'integer', example: 1),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Ticket retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            ref: '#/components/schemas/TicketResponse'
                        ),
                    ],
                ),
            ),
            new OA\Response(
                response: 404,
                description: 'Ticket not found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Ticket not found'
                        ),
                    ],
                ),
            ),
            new OA\Response(response: 429, description: 'Too many requests'),
        ],
    )]
    public function show(int $id): JsonResponse
    {
        try {
            $ticket = $this->ticketService->getTicketOrFail($id);

            return $this->successResponse(new TicketResource($ticket));
        } catch (TicketNotFoundException $e) {
            return $this->errorResponse($e->getMessage(), 404);
        }
    }
}
