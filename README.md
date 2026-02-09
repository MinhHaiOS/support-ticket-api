# Smart Support Ticket System API

A Laravel-based backend API for a Smart Support Ticket System with AI Agent integration. The AI agent automatically categorizes tickets, analyzes sentiment, and drafts suggested replies.

## Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Setup Instructions](#setup-instructions)
  - [Docker Setup (Recommended)](#docker-setup-recommended)
  - [Local Development Setup](#local-development-setup)
- [API Documentation](#api-documentation)
- [API Usage](#api-usage)
- [AI Integration](#ai-integration)
  - [Prompt Strategy](#prompt-strategy)
  - [AI Providers](#ai-providers)
- [Architecture](#architecture)
- [Testing](#testing)
- [Code Quality](#code-quality)
- [Configuration](#configuration)
- [Troubleshooting](#troubleshooting)
- [Contributing](#contributing)
- [License](#license)

## Features

- **Ticket Management**: Create and retrieve support tickets via REST API
- **AI-Powered Analysis**: Automatic categorization, sentiment analysis, and reply suggestions
- **Asynchronous Processing**: AI enrichment via queue jobs for better performance
- **Caching**: Redis-based caching with file fallback for ticket retrieval
- **Rate Limiting**: Protect API from abuse with configurable rate limits
- **Reliability**: Failed ticket recovery system ensures no data loss
- **Health Monitoring**: Built-in health check endpoint

## Tech Stack

- **Framework**: Laravel 12.x
- **Language**: PHP 8.2+
- **Database**: SQLite (development) / MySQL (production)
- **Cache**: Redis (primary) / File (fallback)
- **Queue**: Database driver
- **AI Provider**: OpenAI-compatible interface with Mock fallback
- **Documentation**: Swagger/OpenAPI, PHPDoc
- **Testing**: PHPUnit

## Project Structure

```
support-ticket-api/
├── app/
│   ├── Console/Commands/         # Artisan commands
│   │   ├── EnrichTicketCommand.php
│   │   ├── ReprocessStuckTicketsCommand.php
│   │   └── RestoreFailedTicketsCommand.php
│   ├── Enums/                    # PHP 8.1 Backed Enums
│   │   ├── TicketCategory.php
│   │   ├── TicketSentiment.php
│   │   └── TicketStatus.php
│   ├── Exceptions/               # Custom exceptions
│   │   └── TicketNotFoundException.php
│   ├── Http/
│   │   ├── Controllers/Api/      # API controllers
│   │   ├── Middleware/           # Custom middleware
│   │   ├── Requests/             # Form request validation
│   │   └── Resources/            # API resources
│   ├── Jobs/                     # Queue jobs
│   │   └── EnrichTicketJob.php
│   ├── Models/                   # Eloquent models
│   │   └── Ticket.php
│   ├── Repositories/             # Repository pattern
│   │   ├── Contracts/            # Interfaces
│   │   └── Eloquent/             # Implementations
│   ├── Services/                 # Business logic
│   │   ├── AI/                   # AI services
│   │   │   ├── AIServiceInterface.php
│   │   │   ├── AIManager.php
│   │   │   ├── MockAIService.php
│   │   │   └── OpenAIService.php
│   │   ├── BaseService.php
│   │   ├── HealthService.php
│   │   └── TicketService.php
│   └── Traits/                   # Reusable traits
│       └── ApiResponse.php
├── config/
│   └── ai.php                    # AI configuration
├── database/
│   ├── migrations/               # Database migrations
│   └── factories/                # Model factories
├── docker/                       # Docker configuration
├── routes/
│   ├── api.php                   # API routes
│   └── web.php                   # Web routes
├── storage/
│   └── api-docs/                 # Generated Swagger docs (gitignored)
├── tests/
│   ├── Feature/                  # Feature tests
│   └── Unit/                     # Unit tests
├── tools/                        # Dev tools - gitignored, download separately
│   └── phpDocumentor.phar        # PHPDoc generator (download from phpdoc.org)
├── Database.md                   # Database documentation
├── Workflow.md                   # Workflow documentation
├── CHANGELOG.md                  # Version history
└── README.md                     # This file
```

## Setup Instructions

### Docker Setup (Recommended)

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd support-ticket-api
   ```

2. **Copy environment file**
   ```bash
   cp .env.example .env
   ```

3. **Configure environment** (optional - for OpenAI integration)
   ```env
   AI_PROVIDER=openai
   OPENAI_API_KEY=your-api-key-here
   ```

4. **Start Docker containers**
   ```bash
   docker-compose up -d
   ```

5. **Access the application**
   - API: http://localhost:3000
   - Swagger UI: http://localhost:3000/api/documentation
   - PHPDoc: http://localhost:3000/php-document
   - Health Check: http://localhost:3000/api/health
   - phpMyAdmin: http://localhost:8080 (user: `laravel`, password: `secret`)

6. **Docker Services Port Mapping**
   | Service    | Host Port | Container Port | Description          |
   |------------|-----------|----------------|----------------------|
   | Nginx      | 3000      | 80             | Web server (API)     |
   | MySQL      | 3307      | 3306           | Database             |
   | Redis      | 6380      | 6379           | Cache                |
   | phpMyAdmin | 8080      | 80             | Database management  |

### Local Development Setup

1. **Prerequisites**
   - PHP 8.2+
   - Composer
   - Node.js & npm
   - SQLite

2. **Clone and install dependencies**
   ```bash
   git clone <repository-url>
   cd support-ticket-api
   composer install
   npm install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup**
   ```bash
   touch database/database.sqlite
   php artisan migrate
   ```

5. **Generate documentation**
   ```bash
   # Swagger documentation
   php artisan l5-swagger:generate
   
   # PHPDoc documentation (download phpDocumentor first)
   mkdir -p tools
   wget -O tools/phpDocumentor.phar https://phpdoc.org/phpDocumentor.phar
   php tools/phpDocumentor.phar -d app -t public/php-document
   ```

6. **Start the development server**
   ```bash
   # Option 1: Simple server
   php artisan serve
   
   # Option 2: Full development with queue worker (recommended)
   composer dev
   ```

7. **Access the application**
   - API: http://localhost:8000
   - Swagger UI: http://localhost:8000/api/documentation
   - PHPDoc: http://localhost:8000/php-document
   - Health Check: http://localhost:8000/api/health

## API Documentation

### Swagger UI

Interactive API documentation is available at:
- **Local**: http://localhost:8000/api/documentation
- **Docker**: http://localhost:3000/api/documentation

### PHPDoc

Code documentation is available at:
- **Local**: http://localhost:8000/php-document
- **Docker**: http://localhost:3000/php-document

## API Usage

### API Versioning

All ticket-related endpoints are versioned using URL prefixes:
- **Current Version**: `v1`
- **Base URL**: `/api/v1/`

The health check endpoint (`/api/health`) remains unversioned as it's for system monitoring.

### Create a Ticket

```bash
curl -X POST http://localhost:8000/api/v1/tickets \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Cannot login to my account",
    "description": "I have been trying to login for the past hour but keep getting an error message."
  }'
```

**Response (201 Created)**:
```json
{
  "success": true,
  "message": "Ticket created successfully.",
  "data": {
    "id": 1,
    "title": "Cannot login to my account",
    "description": "I have been trying to login for the past hour...",
    "status": "Open",
    "status_message": "Open",
    "created_at": "2026-02-07T12:00:00+00:00",
    "updated_at": "2026-02-07T12:00:00+00:00"
  }
}
```

Note: AI-generated fields (category, sentiment, suggested_reply, urgency) are not included in the creation response as they are processed asynchronously.

### Get a Ticket

```bash
curl http://localhost:8000/api/v1/tickets/1
```

**Response (200 OK)** - After AI processing:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "Cannot login to my account",
    "description": "I have been trying to login for the past hour...",
    "status": "Open",
    "status_message": "Open",
    "category": "Technical Issue",
    "sentiment": "Negative",
    "suggested_reply": "We apologize for the inconvenience...",
    "urgency": "High",
    "created_at": "2026-02-07T12:00:00+00:00",
    "updated_at": "2026-02-07T12:00:05+00:00"
  }
}
```

### Health Check

```bash
curl http://localhost:8000/api/health
```

**Response (200 OK)**:
```json
{
  "success": true,
  "data": {
    "status": "healthy",
    "checks": {
      "database": true,
      "cache": true
    },
    "timestamp": "2026-02-07T12:00:00+00:00"
  }
}
```

## AI Integration

### Why Asynchronous Processing?

The AI enrichment is processed **asynchronously** via queue jobs for several reasons:

1. **Response Time**: Ticket creation returns immediately (< 100ms) instead of waiting for AI processing (2-5 seconds)
2. **Reliability**: If AI service is temporarily unavailable, the ticket is still saved
3. **Scalability**: Queue workers can be scaled independently based on load
4. **User Experience**: Users get immediate confirmation that their ticket was received
5. **Retry Mechanism**: Failed AI calls can be automatically retried without user intervention

### Prompt Strategy

The AI is configured as **"A Helpful Customer Support Agent"** with a structured prompt that:

1. **Defines the Role**: The AI acts as a support agent, ensuring responses are professional and empathetic
2. **Enforces JSON Output**: The prompt explicitly requires valid JSON output without markdown or extra text
3. **Specifies Categories**: Pre-defined categories ensure consistent classification:
   - Technical Issue
   - Billing
   - General Inquiry
   - Feature Request
   - Other

4. **Sentiment Analysis**: Three-tier sentiment classification:
   - Positive
   - Neutral
   - Negative

5. **Urgency Derivation**: Based on sentiment and content:
   - Low
   - Medium
   - High

All prompts and parameters are configurable via `config/ai.php`, following the principle of keeping business logic out of services and jobs.

### AI Providers

#### OpenAI Service
When `OPENAI_API_KEY` is configured, the system uses the OpenAI API:
```env
AI_PROVIDER=openai
OPENAI_API_KEY=sk-your-api-key
OPENAI_MODEL=gpt-3.5-turbo
OPENAI_TEMPERATURE=0.3
```

#### Mock AI Service
For development or when no API key is available, a mock service provides realistic responses:
```env
AI_PROVIDER=mock
```

The mock service:
- Simulates realistic processing delays (1-3 seconds)
- Uses keyword detection for category classification
- Provides contextually appropriate responses
- Returns valid JSON matching the expected schema

## Architecture

### Design Principles

- **SOLID**: Single responsibility, dependency injection, interface segregation
- **DRY**: Reusable traits, base classes, and services
- **KISS**: Simple, focused components
- **Repository Pattern**: Abstract database access
- **Service Layer**: Encapsulate business logic

### Key Patterns

1. **Thin Controllers**: Controllers only handle HTTP concerns
2. **Form Requests**: Validation before reaching controllers
3. **API Resources**: Transform models to JSON responses
4. **Job-Command Pattern**: Jobs delegate to commands for testability
5. **Factory Pattern**: AI service selection based on configuration

### Data Flow

```
Request → Middleware → Controller → FormRequest → Service → Repository → Model → Database
                                         ↓
                                    Queue Job → Command → AI Service
```

## Testing

Run the test suite:
```bash
# All tests
php artisan test

# With coverage
php artisan test --coverage

# Specific test file
php artisan test tests/Feature/TicketCreationTest.php
```

### Test Coverage

- **TicketCreationTest**: Ticket creation validation and success cases
- **AIFlowTest**: AI enrichment job and command testing
- **TicketRetrievalTest**: Ticket retrieval and caching
- **ReliabilityTest**: Rate limiting, failover logging, recovery

## Code Quality

```bash
# Format code (Laravel Pint)
composer pint

# Check code standards (PHPCS)
composer sniff

# Fix code standards
composer fix

# Static analysis (Larastan)
composer analyse

# Syntax check
composer lint

# Run all checks
composer pint && composer sniff && composer analyse && composer lint && php artisan test
```

## Configuration

### Environment Variables

| Variable | Description | Default |
|----------|-------------|---------|
| `AI_PROVIDER` | AI service provider (openai/mock) | `mock` |
| `OPENAI_API_KEY` | OpenAI API key | - |
| `OPENAI_MODEL` | OpenAI model to use | `gpt-3.5-turbo` |
| `OPENAI_TEMPERATURE` | Response creativity (0-1) | `0.3` |
| `OPENAI_TIMEOUT` | API request timeout (seconds) | `30` |
| `CACHE_STORE` | Cache driver | `database` |
| `QUEUE_CONNECTION` | Queue driver | `database` |

### AI Configuration

All AI-related settings are in `config/ai.php`:
- Provider selection
- API credentials
- Model parameters
- System and user prompts
- Category keywords (for mock service)

## Troubleshooting

### Swagger UI shows "Fetch error"
1. Ensure documentation is generated: `php artisan l5-swagger:generate`
2. Check that `storage/api-docs/api-docs.json` exists
3. Clear config cache: `php artisan config:clear`

### AI enrichment not working
1. Check queue worker is running: `php artisan queue:work`
2. Check failed jobs: `php artisan queue:failed`
3. Verify AI configuration in `.env`

### Tickets stuck in processing
Run the reprocess command:
```bash
php artisan tickets:reprocess-stuck
```

### Failed tickets not saving
Check the failed tickets log:
```bash
cat storage/logs/failed_tickets.log
```

Restore failed tickets:
```bash
php artisan tickets:restore-failed
```

## To Do

The following improvements are planned for future releases:

### High Priority

- [ ] **Named Queue for AI Processing**: Change from `default` queue to a named queue like `ai-processing` for better job management and monitoring
- [ ] **Spam Prevention**: Implement duplicate ticket detection to avoid spam (e.g., check for similar title/description within a time window)
- [ ] **Circuit Breaker Pattern**: Implement circuit breaker for OpenAI API calls to prevent cascading failures when the AI service is down
- [ ] **Input Sanitization**: Add `prepareForValidation()` method in StoreTicketRequest to sanitize inputs with `strip_tags()`

### Medium Priority

- [ ] **User Authentication**: Add user authentication and associate tickets with users (user_id foreign key)
- [ ] **Ticket Listing**: Add `GET /api/v1/tickets` endpoint with pagination, filtering, and sorting
- [ ] **Ticket Status Update**: Add `PATCH /api/v1/tickets/{id}` endpoint to update ticket status (Open → Resolved)
- [ ] **Soft Deletes**: Implement soft deletes for tickets to maintain audit trail
- [ ] **Job Retry Configuration**: Configure max tries and backoff strategy for EnrichTicketJob
- [ ] **Request ID Propagation**: Ensure X-Request-ID is passed to queue jobs for end-to-end tracing

### Low Priority

- [ ] **Ticket Attachments**: Support file attachments for tickets
- [ ] **Email Notifications**: Send email notifications when ticket status changes
- [ ] **Webhook Support**: Add webhook notifications for ticket events
- [ ] **API Rate Limiting by User/IP**: Implement more granular rate limiting per user or IP address
- [ ] **Bulk Operations**: Support bulk ticket creation or status updates
- [ ] **Search Functionality**: Add full-text search for tickets
- [ ] **Dashboard Statistics**: Add endpoints for ticket statistics (count by status, category, sentiment)

### Technical Debt

- [ ] **Increase Test Coverage**: Add more edge case tests and integration tests
- [ ] **Performance Optimization**: Add database query optimization and eager loading where needed
- [ ] **API Versioning Strategy**: Document the deprecation policy for API versions
- [ ] **Logging Improvements**: Add structured logging with more context for debugging

### DevOps

- [ ] **CI/CD Pipeline**: Set up GitHub Actions for automated testing and deployment
- [ ] **Monitoring**: Add application performance monitoring (APM) integration
- [ ] **Health Check Enhancements**: Add more detailed health checks (queue health, AI service health)

## Contributing

1. Follow conventional commits
2. Run code quality checks before committing
3. Write tests for new features
4. Update documentation as needed

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
