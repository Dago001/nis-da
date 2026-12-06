# Deploying NIS Digital Academy (NIS-DA) on Render + Neon PostgreSQL

This guide deploys **NIS Digital Academy (Moodle 5.1.10)** for live testing using **Neon** (free serverless PostgreSQL) and **Render** (Docker Web Service).

---

## Step 1: Create Your Neon PostgreSQL Database
1. Sign in to [https://console.neon.tech](https://console.neon.tech) and create a new project (e.g. `nisda-moodle`, PostgreSQL 16/17/18).
2. In your Neon Dashboard, click **Connect** and turn **OFF** "Connection pooling" (Moodle requires a **direct** PostgreSQL connection).
3. Copy your direct connection string — it looks like:
   ```text
   postgresql://neondb_owner:YOUR_PASSWORD@ep-xxxx.region.aws.neon.tech/neondb?sslmode=require
   ```

## Step 2: Import Your Local NIS-DA Database into Neon
Your local database dump has already been exported to `C:\nis-lms\nisda_moodle_export.sql` (not committed to GitHub). Run this single PowerShell command to upload all 10 courses, 40 quizzes, accounts, and plugins to Neon:

```powershell
psql "YOUR_NEON_DIRECT_CONNECTION_STRING" -f C:\nis-lms\nisda_moodle_export.sql
```

## Step 3: Deploy on Render
1. Go to [https://dashboard.render.com](https://dashboard.render.com) → **New +** → **Blueprint** (or **Web Service**).
2. Connect your GitHub repository: **`https://github.com/Dago001/nis-da`** (`main` branch).
3. Render automatically detects `render.yaml` and `Dockerfile`.
4. Paste your **Neon direct connection string** into the **`DATABASE_URL`** environment variable.
5. Click **Deploy** (initial Docker build takes ~3–4 minutes).

## Step 4: Verify & Open Your Live Testing URL
Once Render shows **Live**, open your Render URL (e.g. `https://nis-digital-academy.onrender.com`):
- **Superadmin**: `superadmin` / `NIS-DA@SuperAdmin2026!`
- **Lecturer**: `asi2.dagogo` / `NIS-DA@Lecturer2026!`
- **Officer (5-Digit)**: `12345` / `NIS-DA@Officer2026!`

> **Tip (Re-generating PDFs on Render Free Tier)**: Because Render Free uses an ephemeral `/var/www/moodledata` disk, if you want the downloadable PDF manuals generated inside the Render container after deploy, open Render **Shell** (or upgrade to Starter + Persistent Disk) and run:
> ```bash
> php /var/www/html/moodle/admin/cli/add_pdfs_section_quizzes_gating.php
> php /var/www/html/moodle/admin/cli/purge_caches.php
> ```
