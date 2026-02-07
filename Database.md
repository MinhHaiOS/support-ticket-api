# Database Design

## Entity Relationship Diagram

```mermaid
erDiagram
    USERS {
        bigint id PK "Primary Key"
        string name "User name"
        string email UK "Unique email"
        timestamp email_verified_at "Nullable"
        string password "Hashed password"
        string remember_token "Session token"
        timestamps timestamps "created_at, updated_at"
    }

    TICKETS {
        bigint id PK "Primary Key"
        string title "Ticket title (required)"
        text description "Ticket description (required)"
        string status "Open | Resolved (indexed)"
        string category "AI-generated category (nullable, indexed)"
        string sentiment "AI-generated sentiment (nullable)"
        text suggested_reply "AI-generated reply (nullable)"
        string urgency "AI-derived urgency (nullable)"
        timestamps timestamps "created_at, updated_at"
    }

    CACHE {
        string key PK "Cache key"
        mediumtext value "Cached value"
        int expiration "Expiration timestamp"
    }

    CACHE_LOCKS {
        string key PK "Lock key"
        string owner "Lock owner"
        int expiration "Lock expiration"
    }

    JOBS {
        bigint id PK "Primary Key"
        string queue "Queue name (indexed)"
        longtext payload "Job payload"
        tinyint attempts "Attempt count"
        int reserved_at "Reserved timestamp (nullable)"
        int available_at "Available timestamp"
        int created_at "Creation timestamp"
    }

    JOB_BATCHES {
        string id PK "Batch ID"
        string name "Batch name"
        int total_jobs "Total jobs count"
        int pending_jobs "Pending jobs count"
        int failed_jobs "Failed jobs count"
        longtext failed_job_ids "Failed job IDs"
        mediumtext options "Batch options (nullable)"
        int cancelled_at "Cancellation timestamp (nullable)"
        int created_at "Creation timestamp"
        int finished_at "Finish timestamp (nullable)"
    }

    FAILED_JOBS {
        bigint id PK "Primary Key"
        string uuid UK "Unique identifier"
        string connection "Queue connection"
        text queue "Queue name"
        longtext payload "Job payload"
        longtext exception "Exception details"
        timestamp failed_at "Failure timestamp"
    }

    SESSIONS {
        string id PK "Session ID"
        bigint user_id FK "User reference (nullable)"
        string ip_address "Client IP (nullable)"
        text user_agent "Browser agent (nullable)"
        longtext payload "Session data"
        int last_activity "Last activity timestamp (indexed)"
    }

    USERS ||--o{ SESSIONS : "has"
```

## Table Descriptions

### Tickets Table
The main business entity for the support ticket system.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | BIGINT | PK, AUTO_INCREMENT | Unique identifier |
| title | VARCHAR(255) | NOT NULL | Support ticket title |
| description | TEXT | NOT NULL | Detailed ticket description |
| status | VARCHAR(255) | NOT NULL, DEFAULT 'Open', INDEX | Ticket status (Open/Resolved) |
| category | VARCHAR(255) | NULLABLE, INDEX | AI-generated category |
| sentiment | VARCHAR(255) | NULLABLE | AI-analyzed sentiment |
| suggested_reply | TEXT | NULLABLE | AI-generated response suggestion |
| urgency | VARCHAR(255) | NULLABLE | Derived urgency level |
| created_at | TIMESTAMP | NULLABLE | Record creation time |
| updated_at | TIMESTAMP | NULLABLE | Last update time |

### Ticket Status Values
- **Open**: Ticket is awaiting resolution
- **Resolved**: Ticket has been addressed

### Ticket Category Values (AI-Generated)
- Technical Issue
- Billing
- General Inquiry
- Feature Request
- Other

### Ticket Sentiment Values (AI-Generated)
- Positive
- Neutral
- Negative

### Urgency Levels (AI-Derived)
- Low
- Medium
- High

## Indexes

### Tickets Table Indexes
- Primary Key: `id`
- Index: `status` - For filtering tickets by status
- Index: `category` - For filtering tickets by category

## Database Compatibility

The schema is designed to be compatible with both:
- **SQLite**: For local development and testing
- **MySQL**: For production environments via Docker

All migrations use Laravel's schema builder which abstracts database-specific syntax.

