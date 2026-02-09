<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use OpenApi\Attributes as OA;

/**
 * OpenAPI Documentation Configuration.
 *
 * This class contains the OpenAPI/Swagger documentation
 * metadata and schema definitions for the Support Ticket API.
 *
 * @author Support Ticket System
 *
 * @since 1.0.0
 */
#[OA\Info(
    version: '1.1.0',
    title: 'Smart Support Ticket API',
    description: 'A backend API for Smart Support Ticket System with AI Agent integration.
    The AI agent automatically categorizes tickets, analyzes sentiment, and drafts suggested replies.

    ## API Versioning
    All ticket-related endpoints are versioned using URL prefix (e.g., `/api/v1/tickets`).
    The current version is **v1**. Health check endpoint remains unversioned.',
    contact: new OA\Contact(
        name: 'Support Team',
        email: 'support@example.com'
    ),
    license: new OA\License(
        name: 'MIT',
        url: 'https://opensource.org/licenses/MIT'
    )
)]
#[OA\Server(
    url: 'http://localhost:8000',
    description: 'Local Development Server'
)]
#[OA\Server(
    url: 'http://localhost:3000',
    description: 'Docker Development Server'
)]
#[OA\Schema(
    schema: 'TicketResponse',
    title: 'Ticket Response',
    description: 'Support ticket response object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'title', type: 'string', example: 'Cannot login to my account'),
        new OA\Property(property: 'description', type: 'string', example: 'I have been trying to login for the past hour.'),
        new OA\Property(
            property: 'status',
            type: 'string',
            enum: ['Open', 'Resolved'],
            example: 'Open'
        ),
        new OA\Property(property: 'status_message', type: 'string', example: 'Open'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
        new OA\Property(
            property: 'category',
            type: 'string',
            nullable: true,
            enum: ['Technical Issue', 'Billing', 'General Inquiry', 'Feature Request', 'Other'],
            example: 'Technical Issue'
        ),
        new OA\Property(
            property: 'sentiment',
            type: 'string',
            nullable: true,
            enum: ['Positive', 'Neutral', 'Negative'],
            example: 'Negative'
        ),
        new OA\Property(
            property: 'suggested_reply',
            type: 'string',
            nullable: true,
            example: 'We apologize for the inconvenience. Please try resetting your password.'
        ),
        new OA\Property(
            property: 'urgency',
            type: 'string',
            nullable: true,
            enum: ['Low', 'Medium', 'High'],
            example: 'High'
        ),
    ],
    type: 'object'
)]
class OpenApiController
{
    // This class serves only for OpenAPI annotations
}
