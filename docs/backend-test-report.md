# HomeIreland backend test report

**Run date** 3 December 2026

**Branch** `fix/backend-reliability`

**Baseline commit** `687dff8`

## Results

| Check | Result |
| --- | --- |
| Baseline PHPUnit run | 64 passed, 327 assertions |
| Final PHPUnit run | **83 passed, 967 assertions**, with zero failures, errors, or skips |
| PHP syntax | 205 files checked across application code, routes, migrations, and tests |
| Laravel route cache | Built successfully with 270 route definitions, including 263 controller-backed entries. The suite checked that all referenced controller actions resolve to public methods. |
| SQLite | All 50 migrations applied to a fresh database. The full suite used synthetic records. |
| MariaDB 11.8.9 | All 50 migrations applied to a fresh database. Focused checks passed for seller counts, master data, contact enquiries, and scheduled order cleanup. |

## What was exercised

| Backend area | Checks performed |
| --- | --- |
| Accounts and API | Registration, verification, password reset, profile validation, duplicate email feedback, deactivation, admin access, the bookings response, and authenticated current-user JSON. |
| Admin workflows | Seller and listing metrics, property and vehicle listing queries, payment history and report filters, PDF export, facilities CRUD, enquiry categories and search, policy updates, and property media submission. |
| Listing workflows | Property search and pagination, vehicle search and checkout, parking create and edit, image handling, listing ownership, and agent slot allocation and retry behavior. |
| Repositories and cache | All seven Eloquent repository classes exercised through direct tests or application requests. Checks included CRUD, filters, counts, paid advertisement tiers, banner ordering, catalog queries, and cache refresh. |
| Checkout | PayPal and Revolut confirmations, pending orders and mismatched amounts, duplicate confirmations, invoice generation, and slot and vehicle fulfillment. Revolut HTTP request construction was checked with a Guzzle mock transport. |
| Background work | Property enquiry job dispatch, email bodies and recipients through the in-memory transport, view counts, image resizing, missing-file handling, developer error alerts, and scheduled stale-order handling. |

## Defects fixed during the audit

- Contact enquiry storage now matches the table used by the admin enquiry inbox. The migration adds missing subject and status fields to existing databases.
- Admin dashboards count the current private-seller role. Loading the property list filters unassigned rows without deleting them.
- Catalog and repository queries now use the migrated column names for location and vehicle catalogs, fuel, advertisement placement, and unread enquiries.
- Clearing the master-data or advertisement cache refreshes cached towns, vehicle models, banners, pages, and tier results.
- Scheduled cleanup marks unpaid orders stale after four days. Recent, completed, and cancelled orders keep their existing states.

## Coverage and outstanding verification

| Instrumented PHP area | Executed lines |
| --- | ---: |
| All included application code | **38.31%** (1,844 of 4,813) |
| Services | 79.35% (703 of 886) |
| Repositories | 86.67% (221 of 255) |
| Queue jobs | 83.87% (52 of 62) |
| HTTP controllers, middleware, and requests | 19.50% (603 of 3,092) |
| Console | 100% (8 of 8) |

All 12 service classes executed during the suite. Xdebug excluded the unused `PropertysController1.php` backup because it declares the same class as the active controller. The route check verifies registration and method resolution. Business behavior is verified by the individual workflow tests.

- Live PayPal captures, Revolut webhooks, Gmail SMTP delivery, and sustained production queue worker behavior remain unverified. Provider tests used mocks and email tests used in-memory transport.
- The legacy messaging flow, imported production data variations, and other controller branches remain gaps. Unused Revolut helpers still include placeholder payment, order, and webhook setup behavior.
- The suite reported a PHP 8.4 deprecation from Laravel Sanctum and PNG interlacing warnings during image handling. The suite completed successfully.

## Reproduce the test run

Use the PHP runtime documented in the README and an isolated SQLite file. Set `XDEBUG_MODE=coverage` for the coverage command when Xdebug 3 is loaded.

```bash
audit_dir="$(mktemp -d)"
touch "$audit_dir/homeireland.sqlite"
export APP_ENV=testing DB_CONNECTION=sqlite DB_DATABASE="$audit_dir/homeireland.sqlite"
php artisan migrate --force --no-interaction
php vendor/bin/phpunit --do-not-cache-result --log-junit "$audit_dir/junit.xml"
XDEBUG_MODE=coverage php vendor/bin/phpunit --do-not-cache-result \
  --coverage-text --coverage-clover "$audit_dir/clover.xml"
APP_ROUTES_CACHE="$audit_dir/routes.php" php artisan route:cache
```

Apply `php artisan migrate --force` as part of deployment for the new enquiry fields.
