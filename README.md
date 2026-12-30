# 🛠 IT Desk Manager 

A role-based **IT Help Desk & Hardware Asset Management** intranet built with **Laravel 13**, **PHP 8.3+**, **SQLite**, and **Bootstrap 5**.

It streamlines internal technical support by connecting every incident ticket directly to a tracked hardware asset—featuring instant **Serial Number Lookup**, separated public/internal conversations, strict role isolation, and downloadable **PDF reports**.


---

## Table of Contents

- [Why This Project?](#why-this-project)
- [Features by Role](#features-by-role)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Database Schema](#database-schema)
- [Security & Exception Handling](#security--exception-handling)
- [Local Setup](#local-setup)
- [Demo Credentials](#demo-credentials)

---

## Why This Project?

Most beginner CRUD demos stop at isolated to-do lists without real business rules. **IT Desk Manager** models a practical internal IT workflow with three core design decisions:

1. **Asset-first ticketing:** Employees cannot submit a blind ticket—they must link it to an assigned or department-shared hardware asset, giving technicians immediate context.
2. **Compact, role-driven architecture:** Instead of creating a separate controller per table action, operations are grouped cleanly by responsibility (`LoginController`, `IndexController`, `EmployeeController`, `TechnicianController`, `AdminController`).
3. **Modern PHP & Laravel 13 conventions:** Uses PHP **Backed Enums** for statuses, roles, and priorities, plus native Laravel 13 model attributes (`#[Fillable]`, `#[Hidden]`) and typed `casts()`.

---

## Features by Role

### Employee
- Personal dashboard with active ticket and assigned asset counts.
- **My Assets:** View directly assigned devices and department-shared equipment (e.g., shared printers), with a quick *Report Issue* shortcut.
- **My Tickets:** Submit incidents linked to a valid asset, filter tickets by status, and follow updates.
- **Public Conversation:** Reply to support threads while completely isolated from internal technician notes.

### IT Technician
- Support dashboard highlighting open, in-progress, critical, and self-assigned tickets.
- **Serial Number Lookup *(Core Feature)*:** Quick search bar available from the top navigation on every screen. Entering a serial number (e.g. `PC-DELL-001`) immediately returns:
  - Assigned user & contact email
  - Department & physical location
  - Hardware specs & lifecycle status
  - Complete historical incident log
- **Ticket Queue & Dual-View Detail:** Filter by status, priority, assignment, or search text. Update status, priority, and assigned technician. Separate tabs for **Public Conversation** (visible to the employee) and **Internal Notes** (amber-tinted workspace visible only to IT staff).
- **Hardware Assets CRUD:** Register, filter, edit, and retire devices with auto-normalized uppercase serial numbers.
- **Single Asset PDF Dossier:** Export a printable technical sheet and incident log directly from Serial Lookup.

### Administrator
- Global system overview with organization-wide KPIs across users, departments, assets, and tickets.
- Full access to all Technician operations (Serial Lookup, Ticket Queue, Asset Inventory).
- **Users & Roles:** Create/edit accounts, filter by role or department, assign roles, update passwords optionally, and activate/deactivate users in one click.
- **Departments:** Create, edit (via modal), and remove departments with live user and asset counters.
- **Reports Module (PDF):** Dedicated sidebar section to export filtered **Tickets Reports** (Landscape A4), **Hardware Inventory Reports** (Landscape A4), and **Asset Technical Sheets** (Portrait A4) using `barryvdh/laravel-dompdf`.

---

## Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend** | Laravel 13, PHP 8.3+ |
| **Database** | SQLite (portable, zero-config for local dev & demo deployments) |
| **Frontend** | Blade Templates, Bootstrap 5.3, Bootstrap Icons, Inter font |
| **PDF Engine** | `barryvdh/laravel-dompdf` |
| **Auth & RBAC** | Laravel Session Auth + custom `EnsureUserHasRole` & `EnsureUserIsActive` middleware |
| **Version Control** | Git & GitHub (Conventional Commits) |

---

## Project Structure

Key custom files added on top of the standard Laravel skeleton:

```text
app/
├── Enums/
│   ├── AssetCategory.php        # pc, monitor, mouse, printer, other
│   ├── AssetStatus.php          # available, assigned, maintenance, retired
│   ├── TicketPriority.php       # low, medium, critical
│   ├── TicketStatus.php         # open, in_progress, resolved, closed
│   └── UserRole.php             # admin, technician, employee
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   └── LoginController.php      # Authentication & session lifecycle
│   │   ├── AdminController.php          # Users, departments & PDF reports
│   │   ├── EmployeeController.php       # Personal assets, ticket reporting & public replies
│   │   ├── IndexController.php          # Role-aware dashboard dispatcher
│   │   └── TechnicianController.php     # Serial lookup, ticket queue, internal notes & assets CRUD
│   └── Middleware/
│       ├── EnsureUserHasRole.php        # Alias: 'role' (HTTP 403 enforcement)
│       └── EnsureUserIsActive.php       # Alias: 'active' (instant logout for disabled users)
└── Models/
    ├── Asset.php
    ├── Department.php
    ├── Ticket.php
    ├── TicketComment.php
    └── User.php

database/
├── migrations/
│   └── 0001_01_01_000000_create_users_table.php   # Full consolidated relational schema
└── seeders/
    └── DatabaseSeeder.php                         # Realistic demo data & serial numbers

resources/views/
├── layouts/
│   ├── app.blade.php            # Authenticated master layout (sidebar + topbar + serial search)
│   └── guest.blade.php          # Centered dark-graphite login layout
├── auth/login.blade.php         # Login form with 1-click demo credential fillers
├── admin/                       # Dashboard, users CRUD, departments CRUD, reports hub
├── technician/                  # Dashboard, serial lookup, ticket dual-view, assets CRUD
├── employee/                    # Dashboard, my assets, my tickets, create/show ticket
└── pdf/                         # Self-contained DomPDF templates (no external CDNs)
    ├── tickets-report.blade.php
    ├── assets-report.blade.php
    └── asset-sheet.blade.php

routes/
└── web.php                      # Grouped by guest, auth/active, employee, tech, and admin
```

---

## Database Schema

All core tables live in a single consolidated initial migration for readability and clean bootstrapping. Enum-backed fields are stored as indexed `string` columns for SQLite compatibility and cast directly to PHP Backed Enums in Eloquent.

```mermaid
erDiagram
    departments ||--o{ users : "has"
    departments ||--o{ assets : "locates"
    users ||--o{ assets : "assigned_to"
    users ||--o{ tickets : "reports"
    users ||--o{ tickets : "handles"
    assets ||--o{ tickets : "linked_to"
    tickets ||--o{ ticket_comments : "contains"
    users ||--o{ ticket_comments : "writes"

    departments {
        int id PK
        string name UK
        string location
    }

    users {
        int id PK
        int department_id FK
        string name
        string email UK
        string password
        string role
        bool is_active
    }

    assets {
        int id PK
        string serial_number UK
        string name
        string category
        string brand
        string model
        string status
        int assigned_user_id FK
        int department_id FK
        text notes
    }

    tickets {
        int id PK
        string ticket_code UK
        int asset_id FK
        int reporter_id FK
        int assigned_to_id FK
        string title
        text description
        string priority
        string status
        timestamp resolved_at
    }

    ticket_comments {
        int id PK
        int ticket_id FK
        int user_id FK
        text body
        bool is_internal
    }
```

### Key Constraints & Indexes
- `assets.serial_number`, `tickets.ticket_code`, `users.email`, and `departments.name` enforce **UNIQUE** constraints.
- `tickets.asset_id` uses `restrictOnDelete()` to preserve historical incident records and prevent accidental deletion of serviced hardware.
- `ticket_comments.ticket_id` uses `cascadeOnDelete()` so comments stay clean with their parent ticket.
- `assigned_user_id`, `department_id`, and `assigned_to_id` use `nullOnDelete()` to avoid broken references if a user or department is removed.
- Composite indexes on `(category, status)`, `(status, priority)`, and `(ticket_id, is_internal)` optimize filtering and comment separation.
- Includes Laravel's default `sessions` and `password_reset_tokens` tables for database-backed authentication.

---

## Security & Exception Handling

### Access Control & Data Isolation
- **Route-level RBAC:** All routes are separated into `employee`, `tech` (`technician` + `admin`), and `admin` prefixes protected by `EnsureUserHasRole`, returning **HTTP 403** on unauthorized access.
- **Immediate Account Revocation:** `EnsureUserIsActive` checks `is_active` on every authenticated request; deactivated accounts are logged out, invalidated, and redirected to `/login`.
- **Ownership Verification (IDOR Prevention):** Employees cannot view or comment on another user's ticket (`abort_unless($ticket->reporter_id === $request->user()->id, 403)`).
- **Internal Notes Isolation:** Employee controllers only query the `publicComments` relation and force `'is_internal' => false` server-side—ignoring any manipulated request payload.
- **Asset Scoping on Ticket Creation:** Server-side query ensures employees can only link tickets to active devices assigned to them or shared inside their own department.

### Validation, Integrity & Hardening
- **Session & CSRF Protection:** Regenerates session ID on login, invalidates session and CSRF token on logout, and protects every state-changing form with `@csrf`.
- **Role-Constrained Assignments:** Ticket assignment validates `assigned_to_id` using a scoped `Rule::exists()` allowing only active `technician` or `admin` accounts.
- **Enum Validation:** All status, priority, category, and role inputs are validated strictly with `Rule::enum(...)`.
- **SQL Injection & XSS Mitigation:** Uses Eloquent / parameterized bindings exclusively and relies on Blade's escaped `{{ }}` output.
- **Password & Attribute Safety:** Passwords use Laravel's `'hashed'` cast and are excluded from serialization via `#[Hidden]`; mass assignment is locked down with `#[Fillable]`.

### Defensive Checks & Exception Handling
- **Foreign Key Guard on Asset Deletion:** Before deleting an asset, `TechnicianController::destroyAsset()` checks for existing ticket history and returns a friendly error message advising retirement instead of triggering a raw SQLite constraint exception.
- **Admin Self-Lockout Guard:** Administrators cannot deactivate their own account or strip their own `admin` role via either the edit form or the status toggle endpoint.
- **Closed Ticket Protection:** Employees are blocked from posting replies to closed tickets.
- **Input Normalization:** Serial numbers are automatically trimmed and uppercased before uniqueness checks and lookups.
- **Production Error Handling:** Keep `APP_DEBUG=false` in production so stack traces and environment details are never exposed to users.

---

## Local Setup

### Prerequisites
- PHP **8.3+** with `sqlite3` / `pdo_sqlite`, `mbstring`, and `dom` extensions enabled
- Composer

### Installation

```bash
# 1. Clone the repository
git clone https://github.com/daniel-rojas-dev/itdesk.git
cd itdesk

# 2. Install PHP dependencies
composer install

# 3. Configure environment
cp .env.example .env
php artisan key:generate

# 4. Create the SQLite database file (if not already present)
touch database/database.sqlite

# 5. Run migrations and seed demo data
php artisan migrate:fresh --seed

# 6. Start the development server
php artisan serve
```

Visit **`http://127.0.0.1:8000`** — you will be redirected to `/login`.

---

## Demo Credentials

The login screen includes **one-click quick-fill buttons** for testing each role. All seeded accounts use the password **`password`**.

| Role | Name | Email |
| :--- | :--- | :--- |
| **Admin** | Alex Carter | `admin@itdesk.local` |
| **IT Technician** | Marcus Reed | `tech@itdesk.local` |
| **IT Technician** | Sarah Miller | `sarah.tech@itdesk.local` |
| **Employee** | John Doe | `john.doe@itdesk.local` |
| **Employee** | Maria Garcia | `maria.garcia@itdesk.local` |
| **Employee** | David Lee | `david.lee@itdesk.local` |

### Suggested Serial Numbers to Test
- **`PC-DELL-001`** — Assigned to John Doe (Finance); includes a resolved ticket, an active critical ticket, and internal technician notes.
- **`MON-LG-003`** — In maintenance (Sales) with an open flickering issue.
- **`PRT-CAN-005`** — Department-shared network printer (HR).
- **`PC-LEN-006`** — Spare laptop available with a clean history.

---

## License

This project is open-source and available for portfolio and educational use under the [MIT License](LICENSE).