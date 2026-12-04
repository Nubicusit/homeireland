# Deploy the HomeIreland test site to Render

The repository includes a Render Blueprint that creates one free Docker web service named `homeireland-test`. It deploys `fix/backend-reliability` with a fresh SQLite database and synthetic property, vehicle, and parking listings. The application uses Render’s generated secret for its Laravel key.

## Deploy

1. Sign in to the [Render Dashboard](https://dashboard.render.com/), then choose **New → Blueprint**.
2. Select `Nubicusit/homeireland` and choose the `fix/backend-reliability` branch. Keep the Blueprint path as `render.yaml`.
3. Review the free web service and deploy it. Once Render reports **Live**, open the service’s `.onrender.com` URL and check `/healthz`. A successful response is `ok`.
4. Open the homepage, property listings, vehicles, and parking pages. Each has synthetic records for testing.

SQLite and uploaded files use the free service’s ephemeral filesystem. Restarts and redeploys can reset test data. Email uses Laravel’s in-memory mailer. Live payment credentials and developer alert delivery are outside this test setup.

## Styles and asset URLs

The Render image serves assets from the current site’s HTTPS origin. In the Render service’s **Environment** tab, leave `ASSET_URL` unset unless you use a separate asset host. Remove an inherited `ASSET_URL` pointing to `homeireland.ie/public`, then redeploy the service. Open the page again and check that `/website/css/style.css` responds with CSS on the Render domain.

For a separate legacy installation that serves assets through a `/public` subpath, set its `ASSET_URL` to that installation’s asset base.

## Test the admin panel

In the Render service’s **Environment** tab, add `RENDER_DEMO_ADMIN_EMAIL` and `RENDER_DEMO_ADMIN_PASSWORD` with a password of at least 16 characters. Redeploy, sign in at `/login`, and open `/admin`. The bootstrap creates the account when its email is absent. Change an existing test account’s password using the application.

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
