# 🚀 Deploy "مسارات" Educational Platform to Render

## Overview

Deploy the Laravel 13 educational platform to **Render** as a Web Service backed by **PostgreSQL**. The project currently uses MySQL locally — we'll switch to PostgreSQL since Render provides free managed PostgreSQL databases.

## User Review Required

> [!IMPORTANT]
> **Database Switch: MySQL → PostgreSQL**
> Render offers free managed PostgreSQL, but not MySQL. Your migrations use `enum()` columns which work fine with both MySQL and PostgreSQL in Laravel, so no migration changes are needed. However, any **raw MySQL queries** (if any) would need adjusting.

> [!WARNING]
> **WebSockets (Laravel Reverb)**
> Render **does not support persistent WebSocket connections** on its free plan. You have 3 options:
> 1. **Disable Reverb for now** and use polling-based alternatives (simplest)
> 2. **Use Pusher/Ably** as a managed WebSocket service (recommended for production)
> 3. **Run Reverb on a separate Background Worker** on Render (extra cost)

> [!IMPORTANT]
> **File Storage**
> Render has an **ephemeral filesystem** — uploaded files are deleted on each deploy. For production, you'll need to switch `FILESYSTEM_DISK` to `s3` with an S3-compatible service. For initial testing, local storage will work (files just won't persist across deploys).

## Open Questions

> [!IMPORTANT]
> 1. **هل عندك account على GitHub ومتصل بـ Render?** — Render بيعمل deploy من Git repo.
> 2. **هل محتاج WebSockets تشتغل دلوقتي ولا ممكن نأجلها؟**
> 3. **هل في data محتاج ينتقل من MySQL المحلي ولا هنبدأ بـ database فاضية؟**

---

## Proposed Changes

### 1. Render Blueprint Configuration

#### [NEW] [render.yaml](file:///c:/laragon_old/www/منصه%20التعليم/render.yaml)

Render Blueprint file that defines all services (web + worker + database) in one config:

```yaml
databases:
  - name: masarat-db
    plan: free
    databaseName: masarat
    user: masarat_user

services:
  # Main Laravel Web Service
  - type: web
    name: masarat-web
    runtime: php
    plan: free
    buildCommand: |
      composer install --no-dev --optimize-autoloader
      npm install
      npm run build
      php artisan config:cache
      php artisan route:cache
      php artisan view:cache
      php artisan storage:link
    startCommand: php artisan serve --host=0.0.0.0 --port=$PORT
    envVars:
      - key: APP_ENV
        value: production
      - key: APP_DEBUG
        value: "false"
      - key: APP_KEY
        generateValue: true
      - key: APP_URL
        fromRenderService:
          type: web
          name: masarat-web
          property: host
      - key: DB_CONNECTION
        value: pgsql
      - key: DATABASE_URL
        fromDatabase:
          name: masarat-db
          property: connectionString
      - key: LOG_CHANNEL
        value: stderr
      - key: SESSION_DRIVER
        value: database
      - key: QUEUE_CONNECTION
        value: database
      - key: CACHE_STORE
        value: database
      - key: FILESYSTEM_DISK
        value: local

  # Background Worker for Queues
  - type: worker
    name: masarat-worker
    runtime: php
    plan: free
    buildCommand: composer install --no-dev --optimize-autoloader
    startCommand: php artisan queue:work --tries=3 --timeout=90
    envVars:
      - key: APP_ENV
        value: production
      - key: DB_CONNECTION
        value: pgsql
      - key: DATABASE_URL
        fromDatabase:
          name: masarat-db
          property: connectionString
```

---

### 2. Build & Deploy Script

#### [NEW] [scripts/render-build.sh](file:///c:/laragon_old/www/منصه%20التعليم/scripts/render-build.sh)

Custom build script for Render deployment:

```bash
#!/usr/bin/env bash
set -e

echo ">>> Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

echo ">>> Installing Node dependencies..."
npm ci

echo ">>> Building frontend assets..."
npm run build

echo ">>> Running Laravel optimizations..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link || true

echo ">>> Running database migrations..."
php artisan migrate --force --no-interaction

echo ">>> Seeding permissions (if needed)..."
# php artisan db:seed --class=RoleSeeder --force --no-interaction

echo ">>> Build complete!"
```

---

### 3. Nginx Configuration for Render

#### [NEW] [render-nginx.conf](file:///c:/laragon_old/www/منصه%20التعليم/render-nginx.conf)

Render's PHP runtime uses Nginx. This config ensures Laravel routing works correctly:

```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass php;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    include fastcgi_params;
}
```

---

### 4. Environment Configuration Updates

#### [MODIFY] [.env.example](file:///c:/laragon_old/www/منصه%20التعليم/.env.example)

Add PostgreSQL and Render-specific environment variables:

```diff
-DB_CONNECTION=sqlite
-# DB_HOST=127.0.0.1
-# DB_PORT=3306
-# DB_DATABASE=laravel
-# DB_USERNAME=root
-# DB_PASSWORD=
+DB_CONNECTION=pgsql
+DATABASE_URL=
+# DB_HOST=127.0.0.1
+# DB_PORT=5432
+# DB_DATABASE=masarat
+# DB_USERNAME=masarat_user
+# DB_PASSWORD=

+# Render sets LOG_CHANNEL=stderr in production
 LOG_CHANNEL=stack
```

---

### 5. Database Configuration Update

#### [MODIFY] [config/database.php](file:///c:/laragon_old/www/منصه%20التعليم/config/database.php)

Ensure PostgreSQL connection properly reads `DATABASE_URL` (Render provides this automatically):

The existing `pgsql` config already has `'url' => env('DB_URL')` — we need to make sure it also reads `DATABASE_URL`:

```diff
 'pgsql' => [
     'driver' => 'pgsql',
-    'url' => env('DB_URL'),
+    'url' => env('DATABASE_URL', env('DB_URL')),
     'host' => env('DB_HOST', '127.0.0.1'),
```

---

### 6. Logging for Production

#### [MODIFY] [config/logging.php](file:///c:/laragon_old/www/منصه%20التعليم/config/logging.php)

Ensure `stderr` channel is available (should already exist in Laravel 13 default config — just verify).

---

### 7. Gitignore Updates

#### [MODIFY] [.gitignore](file:///c:/laragon_old/www/منصه%20التعليم/.gitignore)

Ensure build artifacts and scratch files are excluded:

```diff
+/scratch
+/.agents
+/.qodo
+render-build.log
```

---

## Step-by-Step Deployment Guide

After we create the files, here's what you'll do on Render:

### Step 1: Push to GitHub
```bash
git add .
git commit -m "feat: add Render deployment configuration"
git push origin main
```

### Step 2: Create Services on Render Dashboard

1. **Create PostgreSQL Database**:
   - Click **"New Postgres"** → Name: `masarat-db` → Plan: **Free** → Create

2. **Create Web Service**:
   - Click **"New Web Service"** → Connect your GitHub repo
   - **Runtime**: PHP (or Docker)
   - **Build Command**: `bash scripts/render-build.sh`
   - **Start Command**: `php artisan serve --host=0.0.0.0 --port=$PORT`
   - **Root Directory**: `.` (project root)

3. **Set Environment Variables** on the Web Service:
   | Variable | Value |
   |----------|-------|
   | `APP_ENV` | `production` |
   | `APP_DEBUG` | `false` |
   | `APP_KEY` | `base64:...` (generate with `php artisan key:generate --show`) |
   | `APP_URL` | `https://your-app.onrender.com` |
   | `DB_CONNECTION` | `pgsql` |
   | `DATABASE_URL` | *(copy from Postgres service "Internal Connection String")* |
   | `LOG_CHANNEL` | `stderr` |
   | `SESSION_DRIVER` | `database` |
   | `QUEUE_CONNECTION` | `database` |
   | `CACHE_STORE` | `database` |

4. **Create Background Worker** (for queues):
   - Click **"New Background Worker"**
   - Same repo, same env vars
   - **Build Command**: `composer install --no-dev --optimize-autoloader`
   - **Start Command**: `php artisan queue:work --tries=3 --timeout=90`

### Step 3: Deploy
Render will automatically build and deploy when you push to `main`.

---

## Verification Plan

### Automated Tests
```bash
# Run locally before push to ensure nothing is broken
php artisan test
php artisan config:clear
```

### Manual Verification
1. ✅ Visit `https://your-app.onrender.com` — homepage loads
2. ✅ Test login/registration flow
3. ✅ Check database connection — courses and users load
4. ✅ Verify `php artisan migrate` ran correctly (check Render deploy logs)
5. ✅ Test queue processing — send a test notification
6. ✅ Check Vite assets load correctly (CSS/JS not broken)

---

## Cost Summary (Render Free Plan)

| Service | Plan | Cost |
|---------|------|------|
| Web Service | Free | $0 |
| PostgreSQL | Free (90 days, then $7/mo) | $0 → $7 |
| Background Worker | Free | $0 |
| **Total** | | **$0/mo** (first 90 days) |

> [!WARNING]
> **Free Plan Limitations:**
> - Web service **sleeps after 15 min of inactivity** (cold start ~30s)
> - PostgreSQL free plan **expires after 90 days** — you'll need to upgrade to Starter ($7/mo) or migrate data
> - 512 MB RAM, shared CPU
> - No persistent disk storage
