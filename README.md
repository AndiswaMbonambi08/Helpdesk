# Helpdesk

A support-ticket web application built with **PHP, Laravel, Eloquent and Blade**.

Customers create tickets and follow conversations. Staff manage ticket status, priority and assignment, reply publicly, and add internal notes. The project focuses on server-side permissions, scoped queries, validated writes and feature tests.

**Status:** Development/portfolio project. The web ticket workflow and feature tests are implemented. A Sanctum REST API and Laravel Sail setup are not implemented in the repository reviewed here.

## Implemented features

- Web registration, login, logout and account/profile-related flows.
- Ticket creation with subject, description, category and priority.
- Paginated ticket lists: customers see their own tickets; staff see all tickets.
- Ticket details and public replies, protected by policies.
- Staff-only changes to status, priority and assignment.
- Internal staff notes filtered out of customer-facing comment queries.
- Validated assignment to agents or admins, not customers.
- Database migrations, factories and synthetic demo data.
- Feature tests for authentication, ticket access, comments, policies and management.

Categories and tags have models and seed data, but management interfaces for categories, tags and users are not implemented. Agent and admin roles currently share the same ticket-management permissions.

## Permissions

| Action | Customer | Agent / Admin |
| --- | --- | --- |
| Create a ticket | Yes | Yes |
| List and view tickets | Own only | All |
| Reply | Own tickets | Any ticket |
| Read internal notes | No | Yes |
| Post internal notes | No; a submitted internal flag is ignored | Yes |
| Change status, priority or assignee | No | Yes |

`TicketPolicy` defines the ticket permissions. The list query uses `Ticket::visibleTo()`, and comments use `Comment::visibleTo()` after ticket access is authorised.

These are application-level Eloquent query scopes, **not database row-level security**. Future query paths must apply the appropriate access checks and scopes too.

## Stack

| Area | Technology |
| --- | --- |
| Backend | PHP, Laravel 13 |
| Persistence | Eloquent; MySQL configured for local development |
| Interface | Blade, Tailwind CSS, Alpine.js, Vite |
| Web authentication | Laravel authentication scaffolding / Breeze |
| Authorisation | Policies, gates and Form Request authorisation |
| Validation | Form Requests and backed enums |
| Testing | PHPUnit feature tests with in-memory SQLite |

`composer.json` declares PHP `^8.3`; the original development setup uses PHP 8.4. Use a PHP version that satisfies the complete locked dependency set and run `composer check-platform-reqs` after installation. Do not infer compatibility from the root PHP constraint alone.

## Local setup

### Requirements

- A compatible PHP runtime and required extensions.
- Composer.
- Node.js/npm compatible with the committed frontend dependencies.
- MySQL; Docker is optional if you already have a local database.
- Git.

The existing instructions use PHP 8.4 with `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip` and `intl`. Confirm the actual installed dependency requirements with Composer.

### Install

```bash
git clone https://github.com/AndiswaMbonambi08/Helpdesk.git
cd Helpdesk
composer install
npm ci
npm run build
```

Copy `.env.example` to `.env`:

```bash
# macOS / Linux
cp .env.example .env
```

```powershell
# Windows PowerShell
Copy-Item .env.example .env
```

```bash
php artisan key:generate
composer check-platform-reqs
```

Keep `.env` private. Never commit real database passwords or application keys.

### Configure MySQL

The committed `.env.example` uses:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=helpdesk
DB_USERNAME=root
DB_PASSWORD=
```

Create a local database and set the matching credentials. Root is the local example, not a deployment recommendation; use a restricted application user outside a disposable demo.

An optional PowerShell example for a new local MySQL container is:

```powershell
$pw = Read-Host "Choose a local MySQL demo password"
docker run -d --name helpdesk-mysql -e MYSQL_ROOT_PASSWORD=$pw -e MYSQL_DATABASE=helpdesk -p 127.0.0.1:3307:3306 mysql:8.4
```

Put that local password in `.env`. Wait until MySQL reports that it is ready before migrating. This example creates a new container; if one already exists, inspect or start it rather than deleting it blindly.

### Create tables and demo data

On a new, disposable local database:

```bash
php artisan migrate --seed
php artisan serve
```

Open the address printed by Artisan, normally `http://localhost:8000`.

The seeder creates fixed demo emails and category/tag names. It is not designed as a repeatable production data import. Do not rerun it blindly on a populated database. `migrate:fresh --seed` drops tables and must only be used when you deliberately intend to erase a disposable development database.

For frontend development, run `npm run dev` in a separate terminal.

## Demo accounts

| Name | Email | Role |
| --- | --- | --- |
| Thandi Nkosi | thandi.nkosi@example.com | Admin |
| Sipho Dlamini | sipho.dlamini@example.com | Agent |
| Lerato Mokoena | lerato.mokoena@example.com | Agent |
| Naledi Khumalo | naledi.khumalo@example.com | Customer |

Seeded accounts use the user factory's shared development password, `password`. These are fictional local demonstration accounts. Do not seed or expose them in a public deployment.

The seeder also creates four additional customers, four categories, four tags and 25 tickets with randomly generated comments.

Seeded comments are authored by the ticket's customer or a staff agent. Only staff-authored comments can be internal notes.

## Suggested demonstration

1. Sign in as a customer and create a ticket.
2. Confirm the customer list shows only that customer's tickets.
3. Sign in as an agent, open the ticket and add a public reply and an internal note.
4. Change its status, priority and assignee.
5. Sign back in as the customer and confirm the public reply is visible but the internal note is not.
6. Run the related feature tests to demonstrate the server-side boundaries.

Use synthetic data only. This sequence is a suggested manual check, not a claim that a current end-to-end run has been verified.

## Tests

```bash
php artisan test
```

Or use the Composer test script:

```bash
composer test
```

`phpunit.xml` configures an in-memory SQLite database, array-backed sessions/cache/mail and a synchronous queue for tests. These tests do not need the local MySQL container. SQLite test results alone do not establish identical behaviour on MySQL.

| Area | Source test coverage |
| --- | --- |
| Authentication and profile | Registration, login, logout, password and profile flows |
| Tickets | Creation, validation, list visibility and access |
| Management | Staff updates, customer refusals and staff-only assignment |
| Comments | Reply access, internal-note creation and visibility |
| Policies | View, reply, manage and internal-note permissions |

Local verification passed with 51 tests and 199 assertions. The GitHub Actions workflow also passed, checking PHP platform requirements, building production frontend assets, and running the tests on PHP 8.4 and Node.js 24. Tests use in-memory SQLite.

## Data model

```mermaid
erDiagram
    USERS ||--o{ TICKETS : raises
    USERS o|--o{ TICKETS : assigned
    USERS ||--o{ COMMENTS : writes
    CATEGORIES o|--o{ TICKETS : groups
    TICKETS ||--o{ COMMENTS : has
    TICKETS }o--o{ TAGS : ticket_tag
```

Roles, statuses and priorities are PHP backed enums cast on the models. Request validation rejects unsupported submitted values; these enum casts are not database-level enum constraints.

## Structure

```text
app/
  Enums/                  Role, status and priority enums
  Http/Controllers/       Authentication, tickets, comments and management
  Http/Requests/          Validation and request authorisation
  Models/                 Eloquent models and visibility scopes
  Policies/               TicketPolicy
database/                 Migrations, factories and demo seeder
resources/views/          Blade interface
routes/                   Web and authentication routes
tests/Feature/            Authentication, ticket, comment and policy tests
```

## Decisions and limitations

- Ticket creation explicitly uses the authenticated user's relationship and validated fields, rather than accepting customer-supplied ownership, status or assignment.
- Staff management accepts only validated status, priority and assignee fields.
- Internal notes share the comments table; visibility is filtered in the query rather than only hidden in a Blade template.
- Agents and admins currently have identical ticket-management capabilities.
- Valid enum statuses are accepted without a dedicated transition workflow; the reply policy does not block closed-ticket replies. Decide and test the intended rules.
- Deleting a customer cascades to their tickets. Deleting an author cascades to their comments. Review whether that is suitable for support-history retention.
- Comments are loaded as a complete collection on the details page; consider pagination for long conversations.
- Category, tag and user administration screens, a Sanctum API and Sail are future work, not implemented features.
- CI covers the SQLite test suite and frontend build. MySQL-backed checks remain future work for behaviours that depend on the deployment database.

## Project scope

Helpdesk is a portfolio project demonstrating a focused support workflow, explicit authorisation, query scoping and feature tests. It is not a claim of a fully deployed or production-audited support platform.
