# Hope Bridge Foundation — Donor & Family Follow-Up CRM

Laravel-based CRM application for **Hope Bridge Foundation** to manage pipeline stages, contacts (`donor_family`, `volunteer`, `school_partner`), follow-up notes, automated tasks, and daily digest notifications with role-based access control (RBAC).

## Database Schema & Relationships
- **`users`**: Stores authenticated staff accounts with a `role` column (`admin` or `fundraiser`).
- **`pipeline_stages`**: Tracks workflow stages (`name`, `slug`, `sort_order`, `is_converted`). Has many `contacts` and `tasks`.
- **`contacts`**: Stores donor families, volunteers, and school partners (`user_id` FK owner, `pipeline_stage_id` FK, `contact_type`, `full_name`, `organization_name`, `email`, `phone`, `city`). Belongs to `user` and `pipeline_stage`, has many `notes` and `tasks`.
- **`notes`**: Stores interaction and follow-up notes (`contact_id` FK, `body`). Belongs to `contact`.
- **`tasks`**: Tracks follow-up tasks (`contact_id` FK, `pipeline_stage_id` FK, `user_id` FK owner, `title`, `due_date`, `status`, `completed_at`). Belongs to `contact`, `pipeline_stage`, and `owner` (`User`). Includes overdue detection (`is_overdue`).
- **`activity_logs`**: Audits system events such as queued daily task digests and pipeline stage changes (`user_id` FK, `event`, `meta` JSON). Belongs to `user`.

## Demo Accounts & Roles (RBAC)
Running `php artisan migrate:fresh --seed` creates the following demo accounts via `DemoUserSeeder` (password for all accounts: `Password123!`):

| Role | Email | Password | Permissions |
|------|-------|----------|-------------|
| **Admin** | `admin@hopebridge.org` | `Password123!` | Can view, create, edit, update, and delete **all** contacts and add notes to any contact. |
| **Fundraiser** | `fundraiser1@hopebridge.org` | `Password123!` | Can view all contacts and add notes, create new contacts, and **only edit/update/delete contacts they own** (`user_id`). |
| **Fundraiser** | `fundraiser2@hopebridge.org` | `Password123!` | Same as Fundraiser 1 — blocked (`403 Forbidden`) from editing, updating, or deleting another fundraiser's contacts. |

## Follow-Up Tasks & Daily Digest Scheduler
- **Task CRUD on Contact Page**: Create, reassign owner, mark done/reopen, and delete follow-up tasks directly from `contacts/{contact}` with **overdue highlighting**.
- **Zero-N+1 Digest Command**: `tasks:send-daily-digest` runs **one eager-loaded query** (`with(['contact', 'owner'])`), groups due/overdue pending tasks by owner, and dispatches `SendDailyTaskDigestJob`.
- **Safe Local Mail Driver**: Uses `MAIL_MAILER=log` (or a sandbox like Mailtrap). **No real donor, family, or external email addresses are contacted.**
- **Queue Driver**: Uses database queues (`QUEUE_CONNECTION=database`).
- **Activity Logging**: Every queued digest records an entry in `activity_logs` (`daily_digest_queued`).

### Running the Scheduler & Queue Locally
1. Start the scheduler loop (configured in `routes/console.php` to run daily at `08:00`):
   ```bash
   php artisan schedule:work
   ```

## Task 4: Pipeline Board, Activity Auditing & Query Optimization
- **Kanban Board & Move API**: Dark-mode SortableJS board at `GET /board` with `PATCH /contacts/{contact}/move` protected by `ContactPolicy` (`AuthorizesRequests`).
- **Automatic Auditing**: `ContactObserver` logs `stage_changed` entries in `activity_logs` whenever `pipeline_stage_id` changes.
- **Feature Tests**: `PipelineBoardTest` verifies board rendering, `403 Forbidden` on unauthorized moves, and activity log creation.
- **Query Optimization (Laravel Debugbar)**:
  - Before eager loading: Not recorded prior to refactor (N+1 risk on per-contact `user` and `pipelineStage` lookups)
  - After eager loading (`contacts` with `user` and `pipelineStage`): **7 statements** total in Debugbar (**4** board queries in `PipelineBoardController`, `24.85ms`, zero N+1)