# Hope Bridge Foundation — Donor & Family Follow-Up CRM

Laravel-based CRM database and backend foundation for **Hope Bridge Foundation** to manage pipeline stages, contacts (`donor_family`, `volunteer`, `school_partner`), follow-up notes, and tasks.

## Database Schema & Relationships
- **`pipeline_stages`**: Tracks workflow stages (`name`, `slug`, `sort_order`, `is_converted`). Has many `contacts` and `tasks`.
- **`contacts`**: Stores donor families, volunteers, and school partners (`pipeline_stage_id` FK, `contact_type`, `full_name`, `organization_name`, `email`, `phone`, `city`). Belongs to `pipeline_stage`, has many `notes` and `tasks`.
- **`notes`**: Stores interaction and follow-up notes (`contact_id` FK, `body`). Belongs to `contact`.
- **`tasks`**: Tracks follow-up tasks (`contact_id` FK, `pipeline_stage_id` FK, `title`, `due_date`, `status`). Belongs to `contact` and `pipeline_stage`.

## Sample Seed Data Note
All seeded records—including the 5 pipeline stages, 65 contacts, 186 notes, and 130 tasks—are **generated fake/sample data** created via Laravel factories and seeders strictly for local development and testing purposes (not real donor or family records).

## Local Setup Instructions
1. Clone the repository and enter the project directory:
   ```bash
   git clone https://github.com/Sameer-dev-0099/hope-bridge-crm.git
   cd hope-bridge-crm
   ```
2. Install PHP dependencies:
   ```bash
   composer install
   ```
3. Configure `.env` for your local MySQL database (`hope_bridge_crm`) and generate the app key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Run migrations and seed generated sample data (5 pipeline stages, 65 contacts, 186 notes, 130 tasks):
   ```bash
   php artisan migrate:fresh --seed
   ```