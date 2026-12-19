# Hope Bridge Foundation — Donor & Family Follow-Up CRM

Laravel-based CRM application for **Hope Bridge Foundation** to manage pipeline stages, contacts (`donor_family`, `volunteer`, `school_partner`), follow-up notes, and tasks with role-based access control (RBAC).

## Database Schema & Relationships
- **`users`**: Stores authenticated staff accounts with a `role` column (`admin` or `fundraiser`).
- **`pipeline_stages`**: Tracks workflow stages (`name`, `slug`, `sort_order`, `is_converted`). Has many `contacts` and `tasks`.
- **`contacts`**: Stores donor families, volunteers, and school partners (`user_id` FK owner, `pipeline_stage_id` FK, `contact_type`, `full_name`, `organization_name`, `email`, `phone`, `city`). Belongs to `user` and `pipeline_stage`, has many `notes` and `tasks`.
- **`notes`**: Stores interaction and follow-up notes (`contact_id` FK, `body`). Belongs to `contact`.
- **`tasks`**: Tracks follow-up tasks (`contact_id` FK, `pipeline_stage_id` FK, `title`, `due_date`, `status`). Belongs to `contact` and `pipeline_stage`.

## Demo Accounts & Roles (RBAC)
Running `php artisan migrate:fresh --seed` creates the following demo accounts via `DemoUserSeeder` (password for all accounts: `Password123!`):

| Role | Email | Password | Permissions |
|------|-------|----------|-------------|
| **Admin** | `admin@hopebridge.org` | `Password123!` | Can view, create, edit, update, and delete **all** contacts and add notes to any contact. |
| **Fundraiser** | `fundraiser1@hopebridge.org` | `Password123!` | Can view all contacts and add notes, create new contacts, and **only edit/update/delete contacts they own** (`user_id`). |
| **Fundraiser** | `fundraiser2@hopebridge.org` | `Password123!` | Same as Fundraiser 1 — blocked (`403 Forbidden`) from editing, updating, or deleting another fundraiser's contacts. |

## Authorization & Feature Tests
- **Policy Enforcement**: `routes/web.php` applies the `auth` middleware, while contact ownership authorization is enforced inside `app/Http/Controllers/ContactController.php` using `app/Policies/ContactPolicy.php`. If a fundraiser attempts to edit, update, or delete another fundraiser's contact, the app returns **`403 Forbidden`**.
- **Automated Tests**: Feature tests in `tests/Feature/ContactManagementTest.php` cover:
  - Fundraiser blocked (`403 Forbidden`) from editing/updating another fundraiser's contact
  - Owner and Admin allowed to update contacts
  - Search and filtering (`search`, `contact_type`, `pipeline_stage_id`)
  - Validation rules and adding notes to contacts
- Run the full test suite (29 tests, 83 assertions):
  ```bash
  php artisan test