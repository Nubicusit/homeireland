# HomeIreland

HomeIreland is a Laravel 10 application for browsing property, vehicles, and parking listings. It includes enquiry forms, listing management, an admin dashboard, and checkout. The frontend uses Blade, Bootstrap, and Vite.

## Recent changes

| Area | Changes |
| --- | --- |
| Homepage | Restored the Properties, Automobiles, Place Ads, Login, and Sign Up buttons for mobile and desktop. Place Ads opens the public advertising page, where visitors can start an advertisement and return to the ad setup after signing in. |
| Admin banners | Fixed the create and edit dialogs, added upload and link validation, and published optional banner buttons on the selected public page. Banner changes refresh the public carousel immediately. |
| Frontend | Fixed mobile menus, keyboard dismissal, the property share dialog, and the advertisement carousel. Site and panel pages load key scripts, icons, and fonts from local assets. |
| Responsive panels | Fixed narrow-screen dashboard and admin layouts, made account menus keyboard accessible, restored support chat and admin replies, and connected vehicle navigation categories to search filters. |
| Search and listings | Property filters persist through pagination, and browsing all listings clears the previous category. Vehicle make, model, and year filters work independently, and result cards open the matching listing. Parking search and detail pages work with the migrated database schema. |
| Forms and dashboards | Property enquiries retain the listing ID. Vehicle enquiries go through the site enquiry form and include the vehicle listing ID. Fixed empty-state and missing-asset errors in the user and admin panels. |
| Accounts and access | Fixed registration role validation, email verification, and password resets. Added admin route and listing ownership checks, corrected broken route definitions, and handled older MariaDB table names. |
| Checkout | Calculates totals from the selected listing or plan, verifies payment status and amount before fulfillment, and generates PDF receipts. Repeated confirmations reuse the existing fulfillment and receipt. |
| Role workflows | Fixed admin reports and filtered PDF export, agent slot checkout, seller vehicle creation and payment, parking listing uploads and edits, and profile saves and deactivation. |
| Developer alerts | Added optional Gmail alerts for reported Laravel errors and HTTP 5xx responses. |

The implementation is in the [backend reliability branch](https://github.com/Nubicusit/homeireland/tree/fix/backend-reliability).

## Development in Codex Cloud

The prepared environment uses PHP 8.4, Composer 2, Node.js, and a local SQLite database. From the existing checkout, add the prepared PHP runtime to your path and start Laravel.

```bash
cd /workspace/homeireland
export PATH="/workspace/.homeireland-setup/bin:$PATH"
APP_ENV=cloud php artisan migrate --force --no-interaction
APP_ENV=cloud php artisan serve --host=127.0.0.1 --port=3000 --tries=1 --no-reload
```

For frontend development, start Vite in a separate shell.

```bash
/workspace/.homeireland-setup/bin/homeireland-vite
```

To rebuild the frontend assets in the prepared Linux environment, run this from the repository root. The override selects the prepared Linux esbuild binary.

```bash
ESBUILD_BINARY_PATH=/workspace/.homeireland-setup/frontend/node_modules/@esbuild/linux-x64/bin/esbuild \
  node node_modules/vite/bin/vite.js build
```

Run the two listing-schema migrations before using the updated parking and vehicle forms. They add missing fields and preserve existing listing data.

For other environments, use the Composer and npm lockfiles to prepare platform-compatible dependencies. Configure Laravel with your own environment settings, generate a local application key, and run `php artisan migrate` against a development database. Use [.env.example](.env.example) as a template for configuration keys. The checkout includes dependency directories, so use a separate staging directory for `npm ci` when preserving the tracked checkout.

## Render test deployment

The free Render Blueprint runs a disposable test site with synthetic listings. See the [deployment instructions](docs/render-test-deploy.md).

## Developer error emails

Alerts are disabled by default. Enable them in the deployment environment with the following settings.

| Variable | Purpose |
| --- | --- |
| `ERROR_ALERTS_ENABLED` | Set to `true` to send alerts. |
| `ERROR_ALERTS_TO` | Recipient. Defaults to `alan.nubicus@gmail.com`. |
| `ERROR_ALERTS_SMTP_USERNAME` | Gmail sender account. Defaults to `alan.nubicus@gmail.com`. |
| `ERROR_ALERTS_SMTP_PASSWORD` | Gmail app password. Set it in the deployment's secret settings. |

The dedicated Gmail mailer uses TLS on port 465. Alerts contain the exception, sanitized message, source file and line, route URL template, timestamp, and stack trace. Repeated occurrences of the same error are suppressed for five minutes. The mailer omits query strings, request headers, and stack trace arguments.

Refresh Laravel's configuration cache after updating deployment settings. Keep deployment credentials in secret settings.

## Verification

From the repository root, with PHP on your path, run the test suite.

```bash
php vendor/bin/phpunit --do-not-cache-result
```

The latest backend audit passed 83 automated tests. Coverage, database checks, and remaining verification gaps are recorded in the [backend test report](docs/backend-test-report.md).

The preceding UI review passed the Vite build and 88 Chromium page checks across public, admin, agent, seller, and regular-user accounts. Browser workflows covered admin report filtering and PDF export, slot selection, vehicle creation and checkout, profile updates, and mobile parking listing creation. Fresh migrations were verified on SQLite and MariaDB.

PayPal and Revolut were verified with mocked provider responses. Live payment, SMTP, and third-party services require a configured deployment for end-to-end verification.
