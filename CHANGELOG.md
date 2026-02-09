# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- API versioning: All ticket endpoints now use `/api/v1/` prefix for versioning
- Documentation: Swagger/OpenAPI documentation with Swagger UI
- Documentation: PHPDoc generation with phpDocumentor
- Documentation: Database diagram (Mermaid)
- Documentation: Workflow diagrams (Mermaid)
- Documentation: Postman collection with environment files
- Configuration: Dependabot for automated dependency updates
- Configuration: docker-compose.yml for complete Docker setup
- Documentation: Comprehensive README with setup instructions

### Changed
- Updated API routes: `POST /api/tickets` → `POST /api/v1/tickets`
- Updated API routes: `GET /api/tickets/{id}` → `GET /api/v1/tickets/{id}`
- Health check endpoint (`/api/health`) remains unversioned for system monitoring
- Updated .gitignore to exclude generated documentation and tools:
  - `.phpdoc/` - PHPDoc cache directory
  - `public/php-document/` - Generated PHPDoc HTML
  - `storage/api-docs/` - Generated Swagger JSON
  - `resources/views/vendor/` - Published vendor views
  - `tools/` - Development tools (phpDocumentor.phar)

## [1.0.0] - 2026-02-08

### Added
- **Core Features**
  - Support ticket creation via REST API (POST /api/tickets)
  - Support ticket retrieval via REST API (GET /api/tickets/{id})
  - Health check endpoint (GET /api/health)

- **AI Integration**
  - Automatic ticket categorization (Technical Issue, Billing, General Inquiry, Feature Request, Other)
  - Sentiment analysis (Positive, Neutral, Negative)
  - Urgency detection (Low, Medium, High)
  - AI-generated suggested replies
  - OpenAI service integration with configurable prompts
  - Mock AI service for development/testing without API key

- **Architecture**
  - Repository pattern for data access abstraction
  - Service layer for business logic encapsulation
  - Form Request validation
  - API Resources for response transformation
  - Traits for reusable API response formatting
  - Enums for ticket status, category, and sentiment

- **Queue System**
  - Asynchronous AI processing via EnrichTicketJob
  - Job-to-Command pattern (EnrichTicketCommand)
  - Reprocess stuck tickets command (tickets:reprocess-stuck)
  - Failed ticket recovery command (tickets:restore-failed)

- **Caching**
  - Ticket caching with automatic invalidation
  - Redis as primary cache driver
  - File cache fallback

- **Reliability**
  - Rate limiting via throttle middleware
  - Centralized error handling with JSON responses
  - Failed ticket logging for data loss prevention
  - Correlation ID middleware (X-Request-ID)
  - 90-day log rotation

- **Development Tools**
  - Docker setup with MySQL, Redis, Nginx
  - SQLite support for local development
  - PHPUnit test suite
  - Laravel Pint for code formatting
  - PHPCS for code standards checking
  - Larastan/PHPStan for static analysis
  - php-parallel-lint for syntax checking

- **Configuration**
  - Environment-based AI provider selection
  - Configurable AI prompts and parameters
  - Configurable rate limits

### Security
- Input validation and sanitization
- Rate limiting protection
- No direct model access outside repositories

### Documentation
- README with setup instructions
- API documentation
- Prompt strategy explanation
- Database schema documentation
- Workflow diagrams

## [0.1.0] - 2026-02-08

### Added
- Initial Laravel 12 project setup
- Basic project structure
- Docker configuration (Dockerfile, docker-compose.yml)
- Code quality tool configuration (Pint, PHPCS, Larastan)
- Git configuration (.gitignore, .gitattributes)

