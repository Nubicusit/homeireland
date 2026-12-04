# Deploy the HomeIreland test site to Render

The repository includes a Render Blueprint that creates one free Docker web service named `homeireland-test`. It deploys `fix/backend-reliability` with a fresh SQLite database and synthetic property, vehicle, and parking listings. The application uses Render’s generated secret for its Laravel key.

## Deploy

1. Sign in to the [Render Dashboard](https://dashboard.render.com/), then choose **New → Blueprint**.
2. Select `Nubicusit/homeireland` and choose the `fix/backend-reliability` branch. Keep the Blueprint path as `render.yaml`.
3. Review the free web service and deploy it. Once Render reports **Live**, open the service’s `.onrender.com` URL and check `/healthz`. A successful response is `ok`.
4. Open the homepage, property listings, vehicles, and parking pages. Each has synthetic records for testing.

SQLite and uploaded files use the free service’s ephemeral filesystem. Restarts and redeploys can reset test data. General email uses Laravel’s in-memory mailer by default. Registration verification can use the HTTPS setup below. Live payments and developer alert delivery are outside this test setup.

## Styles and asset URLs

The Render image serves assets from the current site’s HTTPS origin. In the Render service’s **Environment** tab, set `ADMIN_SEED_EMAIL` and `ADMIN_SEED_PASSWORD`. Use a unique password with 16 to 72 bytes. Save the variables and deploy the latest commit from `fix/backend-reliability`.

On startup the container runs `php artisan migrate --force`, then `php artisan db:seed --class=AdminSeeder --force`. Once the service is **Live**, sign in at `/login` with those credentials and open `/admin`. If the service came from the original Blueprint, the existing `RENDER_DEMO_ADMIN_EMAIL` and `RENDER_DEMO_ADMIN_PASSWORD` pair is accepted as a fallback.

The seeder creates an admin once per database and preserves existing credentials. Use a fresh email if the address is already registered as a regular user. Keep the environment variables on a free SQLite deployment so startup can recreate the administrator if the filesystem resets.

## Deliver registration verification emails

1. Verify a sending domain in Resend and create a send-only API key.
2. In the Render service’s **Environment** tab, set `RESEND_API_KEY` to that key and `MAIL_FROM_ADDRESS` to a sender on the verified domain.
3. Redeploy the latest commit. Register a test account or sign in to an existing unverified account and choose **Resend verification email**.

With a Resend key configured, verification uses the provider’s HTTPS API on port 443 even when `MAIL_MAILER=array`. Render’s free web services block outbound SMTP on ports 25, 465, and 587. A configured SMTP mailer remains an option on hosts that allow it when the Resend key is absent. This HTTPS setup covers registration and verification-code resend.

Check the Render startup logs for `AdminSeeder created a verified administrator.` or `AdminSeeder found an existing administrator. Credentials preserved.`. If the logs show that seeding was skipped, set both admin variables and redeploy. If you have Render Shell access and use the Blueprint’s default SQLite database, run the following command after setting the admin credentials. For a custom database, use the same connection settings as the web service.

```bash
DB_CONNECTION=sqlite DB_DATABASE=/var/www/html/storage/app/render.sqlite \
  php artisan db:seed --class=AdminSeeder --force
```

## Run the same image locally

```bash
docker build -t homeireland-render-test .
docker run --rm -p 127.0.0.1:8080:8080 \
  -e APP_ENV=production -e APP_DEBUG=false \
  -e RENDER_APP_SECRET="$(openssl rand -hex 32)" \
  -e APP_URL=http://127.0.0.1:8080 \
  -e RENDER_DEMO_DATA=true -e MAIL_MAILER=array \
  homeireland-render-test
```

The container runs migrations before Apache starts. Its document root is `public`. Build inputs exclude local environment files, the database dump, and previously uploaded media. Vite assets and PHP dependencies are built from the repository’s lockfiles.
