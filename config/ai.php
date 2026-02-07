<?php

use App\Enums\TicketCategory;
use App\Enums\TicketSentiment;

return [

    /*
     |--------------------------------------------------------------------------
     | AI Provider Configuration
     |--------------------------------------------------------------------------
     |
     | Configuration for the AI service used for ticket analysis.
     |
     */

    'provider' => env('AI_PROVIDER', 'openai'),

    'openai' => [
        'api_key' => env('OPENAI_API_KEY', ''),
        'base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
        'model' => env('OPENAI_MODEL', 'gpt-3.5-turbo'),
        'temperature' => env('OPENAI_TEMPERATURE', 0.3),
        'timeout' => env('OPENAI_TIMEOUT', 30),
    ],

    /*
     |--------------------------------------------------------------------------
     | AI Prompts
     |--------------------------------------------------------------------------
     |
     | Prompts used for ticket analysis. The AI is defined as
     | "A Helpful Customer Support Agent".
     |
     */

    'prompts' => [
        'system' => <<<'PROMPT'


You are a Helpful Customer Support Agent.
Your task is to analyze support tickets and provide structured classification data.

Analyze the ticket and respond with a valid JSON object containing exactly these fields:
- category: One of "Technical Issue", "Billing", "General Inquiry", "Feature Request", "Other"
- sentiment: One of "Positive", "Neutral", "Negative"
- urgency: One of "Low", "Medium", "High"
- suggested_reply: A professional, empathetic response the support agent could send

IMPORTANT: Respond ONLY with valid JSON. No markdown formatting, no code blocks, no extra text before or after the JSON.
PROMPT,

        'user' => "Ticket Title: {title}\n\nTicket Description: {description}",
    ],

    /*
     |--------------------------------------------------------------------------
     | Category Detection Keywords (for Mock AI)
     |--------------------------------------------------------------------------
     |
     | Maps keywords to TicketCategory enum cases for detection.
     |
     */

    'category_keywords' => [
        TicketCategory::TECHNICAL->value => [
            'error', 'bug', 'crash', 'not working', 'broken', 'issue', 'problem', 'fail',
        ],
        TicketCategory::BILLING->value => [
            'invoice', 'payment', 'charge', 'refund', 'subscription', 'billing', 'price', 'cost',
        ],
        TicketCategory::FEATURE->value => [
            'feature', 'suggest', 'would be nice', 'add', 'request', 'enhancement', 'improve',
        ],
        TicketCategory::GENERAL->value => [
            'how to', 'question', 'help', 'information', 'wondering', 'know',
        ],
    ],

    /*
     |--------------------------------------------------------------------------
     | Sentiment Detection Keywords (for Mock AI)
     |--------------------------------------------------------------------------
     */

    'sentiment_keywords' => [
        TicketSentiment::NEGATIVE->value => [
            'angry', 'frustrated', 'terrible', 'awful', 'worst', 'hate', 'unacceptable', 'disappointed',
        ],
        TicketSentiment::POSITIVE->value => [
            'thanks', 'great', 'love', 'excellent', 'amazing', 'happy', 'pleased', 'wonderful',
        ],
    ],

    /*
     |--------------------------------------------------------------------------
     | Urgency Detection Keywords (for Mock AI)
     |--------------------------------------------------------------------------
     */

    'urgency_keywords' => [
        'High' => ['urgent', 'asap', 'immediately', 'critical', 'emergency', 'down', 'blocked'],
        'Low' => ['when you can', 'no rush', 'eventually', 'minor', 'small'],
    ],

    /*
     |--------------------------------------------------------------------------
     | Reply Templates (for Mock AI)
     |--------------------------------------------------------------------------
     */

    'reply_templates' => [
        'greeting' => 'Thank you for contacting our support team regarding "{title}".',
        'empathy' => [
            TicketSentiment::NEGATIVE->value => ' We sincerely apologize for any inconvenience.',
            TicketSentiment::POSITIVE->value => ' We appreciate your positive feedback!',
            TicketSentiment::NEUTRAL->value => '',
        ],
        'action' => [
            TicketCategory::TECHNICAL->value => ' Our technical team is reviewing your issue.',
            TicketCategory::BILLING->value => ' Our billing department will respond within 24 hours.',
            TicketCategory::FEATURE->value => " We've logged your suggestion for our product team.",
            TicketCategory::GENERAL->value => " We'll get back to you with the information you need.",
            TicketCategory::OTHER->value => " We're looking into your request.",
        ],
        'closing' => ' Best regards, Support Team',
    ],

];
