# Helpdesk

A support-ticket system built with PHP and Laravel. Customers raise tickets, support agents reply, assign and resolve them, and admins manage the setup.

This is a learning project built feature by feature, with one branch and pull request per feature.

## Status

| Feature | Status |
|---|---|
| Database models, factories and seeder | Done |
| Authentication (register, log in, log out) | Done |
| Create, list and view tickets | Done |
| Comments and internal staff notes | Done |
| Roles and policies | Done |
| REST API with Sanctum tokens | Planned |
| Automated feature tests | Planned |
| Docker with Laravel Sail | Planned |

## Features

**Customers** can
- raise a ticket with a subject, description, category and priority
- see only their own tickets and follow their status
- reply to their own tickets

**Agents** can
- see all tickets and assign them
- change a ticket's status and priority
- reply to customers and leave internal notes that customers never see

**Admins** can do everything agents can, and also manage categories, tags and users.

## Tech stack

| Area | Technology |
|---|---|
| Language and framework | PHP 8.4, Laravel 13 |
| Database | MySQL 8.4 (run in Docker) |
| ORM | Eloquent, with migrations, factories and seeders |
| Front end | Blade templates, HTML, CSS and JavaScript |
| Authentication | Laravel Breeze (web), Laravel Sanctum (API) |
| Authorization | Laravel policies |
| Testing | PHPUnit feature tests |
| Version control | Git and GitHub, one branch per feature |

## Getting started

### Requirements

- PHP 8.4 with the extensions `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip` and `intl`
- Composer
- Node.js (LTS)
- Docker Desktop (for MySQL)
- Git

### Set up

```powershell
git clone https://github.com/AndiswaMbonambi08/Helpdesk.git
cd Helpdesk
composer install
npm install
npm run build
Copy-Item .env.example .env
php artisan key:generate
```

### Start MySQL

Generate a password, start the database and keep the password for the next step:

```powershell
$pw = -join ((48..57) + (65..90) + (97..122) | Get-Random -Count 24 | ForEach-Object { [char]$_ })
docker run -d --name helpdesk-mysql -e MYSQL_ROOT_PASSWORD=$pw -e MYSQL_DATABASE=helpdesk -p 3307:3306 mysql:8.4
$pw
```

Open `.env` and set `DB_PASSWORD` to that value. The other database values are already in `.env.example`. `.env` is ignored by Git, so the password is never committed.

MySQL needs up to a minute to finish its first start. Wait until `docker logs helpdesk-mysql` shows `ready for connections` with `port: 3306` before the next step.

### Create the tables and demo data

```powershell
php artisan migrate:fresh --seed
php artisan serve
```

Open http://localhost:8000.

### Demo accounts

These accounts are created by the seeder for development only. They share one default development password defined in the user factory.

| Name | Email | Role |
|---|---|---|
| Thandi Nkosi | thandi.nkosi@example.com | Admin |
| Sipho Dlamini | sipho.dlamini@example.com | Agent |
| Lerato Mokoena | lerato.mokoena@example.com | Agent |
| Naledi Khumalo | naledi.khumalo@example.com | Customer |

The seeder also creates 4 more customers, 4 categories, 4 tags and 25 tickets with comments.

## Testing

```powershell
php artisan test
```

Feature tests live in `tests/Feature`, grouped by area. They run against an in-memory SQLite database, so Docker does not need to be running.

| Area | Covers |
|---|---|
| Authentication | Register, log in, log out, password reset and profile |
| Tickets | Create, validation, list scoping and view access |
| Ticket management | Staff change status, priority and assignee, and customers cannot |
| Comments | Replies, internal notes hidden from customers and access checks |
| Policies | Who can view, reply to and manage tickets, and who can post internal notes |
| API | Token auth, validation and responses (planned) |

## Data model

```mermaid
erDiagram
    USERS ||--o{ TICKETS : raises
    USERS ||--o{ TICKETS : "is assigned"
    USERS ||--o{ COMMENTS : writes
    CATEGORIES ||--o{ TICKETS : groups
    TICKETS ||--o{ COMMENTS : has
    TICKETS }o--o{ TAGS : "ticket_tag"
```

| Table | Purpose |
|---|---|
| `users` | People, with a `role` of customer, agent or admin |
| `tickets` | A support request with a status, priority, owner and optional assignee |
| `categories` | Groups tickets, for example Billing or Technical Support |
| `tags` | Free-form labels attached to tickets |
| `ticket_tag` | Pivot table for the many-to-many link between tickets and tags |
| `comments` | Replies on a ticket, with an `is_internal` flag for staff-only notes |

Roles, ticket statuses and priorities are PHP backed enums (`UserRole`, `TicketStatus`, `TicketPriority`) stored as strings and cast on the models.

## Project structure

```
app/
  Enums/                   UserRole, TicketStatus, TicketPriority
  Http/
    Controllers/Auth/      Breeze web authentication controllers
    Controllers/           TicketController, CommentController, TicketManagementController
    Requests/Auth/         Login request validation
    Requests/              StoreTicketRequest, StoreCommentRequest, UpdateTicketRequest
  Models/                  User, Ticket, Category, Tag, Comment
  Policies/                TicketPolicy
database/
  migrations/              Table definitions
  factories/               Fake data for development and tests
  seeders/                 Demo data
resources/views/           Blade views (auth, layouts, components, profile, tickets)
routes/
  web.php                  Web routes
  auth.php                 Authentication routes
tests/
  Feature/Auth/            Authentication tests
  Feature/Tickets/         Ticket tests
  Feature/Comments/        Comment tests
  Feature/Policies/        Policy tests
```

## Decisions

- **Enums, not magic strings.** Role, status and priority are enums, so an invalid value cannot be saved by accident.
- **Explicit pivot table name.** The `ticket_tag` table is named in both models instead of relying on Laravel's alphabetical default.
- **Internal notes are a flag on comments.** Staff-only notes live in the same table as replies, filtered by `is_internal`.
- **MySQL in Docker on port 3307.** It avoids clashing with any MySQL already on the machine and keeps setup repeatable.
- **Breeze for web authentication.** Registration only sets name, email and password, so new users are always customers and nobody can self-register as staff.
- **Policies hold the access rules.** TicketPolicy decides who can view, reply to and manage a ticket and who can post internal notes, so controllers and requests never repeat the checks.
- **No secrets in the repository.** Passwords and keys live only in `.env`, which is ignored by Git.

## Roadmap

Each item is built on its own branch and merged by pull request:

1. `feature/database-models`: enums, migrations, models, factories and seeder
2. `feature/auth`: register, log in and log out
3. `feature/tickets-crud`: create, list and view tickets
4. `feature/comments`: replies and internal notes
5. `feature/policies`: customers see only their own tickets
6. `feature/api`: REST API with Sanctum and API Resources
7. `feature/tests`: feature tests for policies, validation and the API
8. `feature/docker-sail`: run everything with Laravel Sail

## Known gaps

- Ticket access rules live in TicketController for now and move into policies on eature/policies.
- The API and Sail are not built yet; see the Status table above.
- Demo passwords are weak on purpose and must never be used outside development.