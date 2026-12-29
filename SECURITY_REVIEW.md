# Security Review — Hope Bridge CRM (Task 5)

## 1. Runtime Schema Queries in Controller
- **What I Found:** `DashboardController` previously called `Schema::hasColumn()` on `contacts` and `tasks`, triggering `information_schema.columns` queries on requests.
- **What I Fixed:** Removed `Schema::hasColumn()` checks, used Eloquent/query-builder aggregates with `pipelineStage` relations, and cached dashboard metrics.

## 2. Mass Assignment Protection
- **What I Found:** Reviewed models and controllers for unsafe `request()->all()` usage or overly broad mass assignment.
- **What I Fixed:** Enforced explicit `$fillable` fields on models and validated request payloads before create/update.

## 3. Authorisation & Ownership Checks
- **What I Found:** Checked protected routes and actions to ensure role middleware and policy/ownership checks prevent unauthorized access or IDOR.
- **What I Fixed:** Kept CRM routes behind `auth` and role middleware, and verified policy/ownership enforcement on record updates.

## 4. Unescaped Output (XSS) & Query Hygiene
- **What I Found:** Audited Blade views for raw `{!! !!}` output and dynamic SQL expressions.
- **What I Fixed:** Kept user/database values escaped with `{{ }}`, used parameterized bindings, and restricted driver expressions (`sqlite` vs `mysql`) to safe constants.
