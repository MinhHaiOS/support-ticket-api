# Workflow Diagrams

## Ticket Creation Flow

```mermaid
sequenceDiagram
    autonumber
    participant Client
    participant API as API Controller
    participant Validation as Form Request
    participant Service as Ticket Service
    participant Repo as Ticket Repository
    participant DB as Database
    participant Queue as Job Queue
    participant Job as EnrichTicketJob
    participant Command as EnrichTicketCommand
    participant AI as AI Service
    participant Cache as Cache Service
    participant Log as Failed Tickets Log

    Client->>API: POST /api/v1/tickets
    API->>Validation: Validate Request
    
    alt Validation Failed
        Validation-->>API: Validation Errors
        API-->>Client: 422 Unprocessable Entity
    end
    
    Validation-->>API: Validated Data
    API->>Service: createTicket(data)
    Service->>Repo: create(data)
    
    alt Database Save Failed
        Repo-->>Service: Exception
        Service->>Log: Log ticket data
        Service-->>API: Throw Exception
        API-->>Client: 500 Server Error
    end
    
    Repo->>DB: INSERT ticket
    DB-->>Repo: Ticket Created
    Repo-->>Service: Ticket Model
    
    Service->>Queue: dispatch(EnrichTicketJob)
    Note over Queue: Job dispatched OUTSIDE transaction
    
    Service-->>API: Ticket (without AI fields)
    API-->>Client: 201 Created
    
    Note over Queue,AI: Asynchronous Processing
    
    Queue->>Job: Process Job
    Job->>Command: Artisan::call('ticket:enrich')
    Command->>Service: enrichTicket(ticketId)
    Service->>Repo: find(ticketId)
    Repo->>DB: SELECT ticket
    DB-->>Repo: Ticket Data
    Repo-->>Service: Ticket Model
    
    Service->>AI: analyze(ticket)
    
    alt AI Processing Failed
        AI-->>Service: Exception
        Note over AI,Service: Retry mechanism activated
        Service->>AI: analyze(ticket) [Retry]
    end
    
    AI-->>Service: Analysis Result (JSON)
    Service->>Repo: update(ticketId, analysis)
    Repo->>DB: UPDATE ticket
    Service->>Cache: invalidate(ticket.id)
    DB-->>Repo: Updated
    Repo-->>Service: Success
```

## Ticket Retrieval Flow

```mermaid
sequenceDiagram
    autonumber
    participant Client
    participant Middleware as Rate Limiter
    participant API as API Controller
    participant Service as Ticket Service
    participant Cache as Cache Service
    participant Repo as Ticket Repository
    participant DB as Database

    Client->>Middleware: GET /api/v1/tickets/{id}
    
    alt Rate Limit Exceeded
        Middleware-->>Client: 429 Too Many Requests
    end
    
    Middleware->>API: Request Passed
    API->>Service: getTicketOrFail(id)
    Service->>Cache: remember("ticket.{id}")
    
    alt Cache Hit
        Cache-->>Service: Cached Ticket
        Service-->>API: Ticket Model
        API-->>Client: 200 OK (from cache)
    end
    
    Note over Cache: Cache Miss
    
    Service->>Repo: find(id)
    Repo->>DB: SELECT ticket
    
    alt Ticket Not Found
        DB-->>Repo: Empty Result
        Repo-->>Service: null
        Service-->>API: TicketNotFoundException
        API-->>Client: 404 Not Found
    end
    
    DB-->>Repo: Ticket Data
    Repo-->>Service: Ticket Model
    Service->>Cache: Store in cache
    Service-->>API: Ticket Model
    API-->>Client: 200 OK (TicketResource)
```

## AI Integration Flow

```mermaid
flowchart TD
    subgraph "AI Service Selection"
        A[Request AI Analysis] --> B{Check AI Provider Config}
        B -->|OpenAI Configured| C[OpenAI Service]
        B -->|No API Key| D[Mock AI Service]
        
        C --> E{API Call Success?}
        E -->|Yes| F[Parse JSON Response]
        E -->|No - Rate Limited| G[Retry with Backoff]
        E -->|No - Other Error| H[Fallback to Mock]
        
        G --> E
        H --> D
        
        D --> I[Generate Simulated Response]
        I --> J[Add Realistic Delay]
        J --> F
        
        F --> K{Valid JSON?}
        K -->|Yes| L[Return Analysis]
        K -->|No| M[Parse Error - Use Defaults]
        M --> L
    end
```

## Failed Ticket Recovery Flow

```mermaid
flowchart TD
    subgraph "Ticket Creation Failure Recovery"
        A[Ticket Creation Fails] --> B[Log to failed_tickets.log]
        B --> C[Scheduled Command Runs]
        C --> D[Read failed_tickets.log]
        D --> E[Rename to processing file]
        E --> F{For Each Line}
        F --> G[Parse JSON Data]
        G --> H{Create Ticket}
        H -->|Success| I[Log to restored_tickets.log]
        H -->|Failure| J[Re-log to failed_tickets.log]
        I --> K{More Lines?}
        J --> K
        K -->|Yes| F
        K -->|No| L[Delete Processing File]
    end
```

## Stuck Ticket Reprocessing Flow

```mermaid
flowchart TD
    subgraph "Reprocess Stuck Tickets"
        A[Scheduled Command: tickets:reprocess-stuck] --> B[Query DB for Stuck Tickets]
        B --> C{Found Stuck Tickets?}
        C -->|No| D[Exit - Nothing to Process]
        C -->|Yes| E[For Each Stuck Ticket]
        E --> F[Dispatch EnrichTicketJob]
        F --> G{More Tickets?}
        G -->|Yes| E
        G -->|No| H[Log Summary]
    end
```

## Health Check Flow

```mermaid
flowchart LR
    A[GET /api/health] --> B[Health Controller]
    B --> C[Health Service]
    C --> D{Check Database}
    C --> E{Check Cache}
    D -->|OK| F[database: true]
    D -->|Fail| G[database: false]
    E -->|OK| H[cache: true]
    E -->|Fail| I[cache: false]
    F & G & H & I --> J{All Checks Pass?}
    J -->|Yes| K[200 OK - healthy]
    J -->|No| L[503 - degraded]
```

## Architecture Overview

```mermaid
flowchart TB
    subgraph "Presentation Layer"
        A[HTTP Request] --> B[Middleware]
        B --> C[Controller]
        C --> D[Form Request]
        C --> E[API Resource]
    end
    
    subgraph "Business Layer"
        F[Services]
        G[Jobs]
        H[Commands]
    end
    
    subgraph "Data Layer"
        I[Repositories]
        J[Models]
        K[Database]
    end
    
    subgraph "External Services"
        L[AI Service]
        M[Cache]
        N[Queue]
    end
    
    C --> F
    F --> I
    I --> J
    J --> K
    
    F --> L
    F --> M
    F --> G
    G --> N
    G --> H
    H --> F
```

