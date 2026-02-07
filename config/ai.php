<?php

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

IMPORTANT: Respond ONLY with valid JSON. No markdown, no code blocks, no extra text.
PROMPT,

        'user' => "Ticket Title: {title}\n\nTicket Description: {description}",
    ],

    /*
     |--------------------------------------------------------------------------
     | Category Detection Keywords (for Mock AI)
     |--------------------------------------------------------------------------
     |
     | Maps keywords to category values for detection.
     | Keys must match TicketCategory enum values.
     |
     */

    'category_keywords' => [
        'Technical Issue' => [
            'error', 'bug', 'crash', 'not working', 'broken', 'issue', 'problem', 'fail',
        ],
        'Billing' => [
            'invoice', 'payment', 'charge', 'refund', 'subscription', 'billing', 'price', 'cost',
        ],
        'Feature Request' => [
            'feature', 'suggest', 'would be nice', 'add', 'request', 'enhancement', 'improve',
        ],
        'General Inquiry' => [
            'how to', 'question', 'help', 'information', 'wondering', 'know',
        ],
    ],

    /*
     |--------------------------------------------------------------------------
     | Sentiment Detection Keywords (for Mock AI)
     |--------------------------------------------------------------------------
     |
     | Keys must match TicketSentiment enum values.
     |
     */

    'sentiment_keywords' => [
        'Negative' => [
            'angry', 'frustrated', 'terrible', 'awful', 'worst', 'hate', 'unacceptable', 'disappointed',
        ],
        'Positive' => [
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
            'Negative' => ' We sincerely apologize for any inconvenience.',
            'Positive' => ' We appreciate your positive feedback!',
            'Neutral' => '',
        ],
        'action' => [
            'Technical Issue' => ' Our technical team is reviewing your issue.',
            'Billing' => ' Our billing department will respond within 24 hours.',
            'Feature Request' => " We've logged your suggestion for our product team.",
            'General Inquiry' => " We'll get back to you with the information you need.",
            'Other' => " We're looking into your request.",
        ],
        'closing' => ' Best regards, Support Team',
    ],

];
