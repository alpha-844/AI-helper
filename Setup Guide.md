# MatchMind – Developer Setup Guide

Welcome to the Laravel version of **MatchMind**! This document explains what has been built and how to get the project running on your local machine.

## 📦 What's already prepared

- **Migrations** – All database tables are defined as Laravel migrations (`leagues`, `teams`, `fixtures`, `users`, `predictions`, `user_favorite_teams`, `sessions`, `standings_cache`).
- **Models** – Eloquent models with relations and fillable attributes (`League`, `Team`, `Fixture`, `User`, `Prediction`, `UserFavoriteTeam`, `Session`, `StandingsCache`).
- **Factories** – Generate fake data for `User`, `Prediction`, `Session`, `UserFavoriteTeam`, `StandingsCache`.
- **Seeders** – Three layers of seeding:
  - **LeaguesTableSeeder** – Fetches real leagues (filtered to England, season 2024) from API‑Football.
  - **TeamsTableSeeder** – Fetches real Premier League teams (20 clubs) from the API.
  - **FixturesTableSeeder** – Fetches all 380 Premier League fixtures (2024/25) from the API.
  - **UsersTableSeeder** – Creates 10 random users + one admin user (`admin` / `admin123`).
  - **UserFavoriteTeamsTableSeeder** – Creates 30 random favorite team relations.
  - **PredictionsTableSeeder** – Creates 100 unique user‑fixture predictions (random scores).
  - **SessionsTableSeeder** – Creates one session per user + 5 expired sessions.
  - **StandingsCacheTableSeeder** – Seeds 5 league‑code entries with dummy standings.
- **API Service** – `App\Services\ApiFootballService` handles all communication with API‑Football (SSL verification disabled for local development).

---

## 🛠️ What you need to do after cloning the repository

### 1. Install PHP dependencies

```bash
composer install
```

### 2. Create your environment file

```bash
cp .env.example .env
```

### 3. Generate the application key

```bash
php artisan key:generate
```

### 4. Configure your database

Edit `.env` and set your **MySQL** credentials:

```cmd
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=matchmind
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

Create the database (if not exists):

```sql
CREATE DATABASE matchmind;
```

### 5. Obtain an API‑Football key (required for automatic seeding)

1. Go to [API‑Football](https://www.api-football.com) and register for a **free tier** account.
2. After login, go to your [dashboard](https://dashboard.api-football.com) and copy your API key.
3. Paste it into your `.env` file:

```cmd
API_FOOTBALL_KEY=your_private_key_here
API_FOOTBALL_BASE_URL=https://v3.football.api-sports.io
```

> **Important**: The free plan allows 100 requests per day. Each full seeding uses about 3 requests (leagues, teams, fixtures). Running the seeders more than 30 times per day will exhaust the limit.

### 6. Run migrations and seeders

This will create all tables and populate them with real + fake data.

```bash
php artisan migrate --seed
```

If you ever need to reset the whole database:

```bash
php artisan migrate:fresh --seed
```

---

## ✅ What you should see after seeding

- **Leagues** – The Premier League (and possibly a few other English leagues) stored in the `leagues` table.
- **Teams** – Exactly 20 Premier League teams (Arsenal, Liverpool, Man United, etc.).
- **Fixtures** – 380 fixtures (home/away matches for the 2024/25 season) with correct dates, statuses, and scores (null for upcoming).
- **Users** – 11 users (one admin + 10 random). All random users have password `password`. The admin credentials are:
  - Username: `admin`
  - Password: `admin123`
- **Predictions** – 100 rows, each linking a random user to a random fixture with a predicted score.
- **Favorite Teams** – 30 random user‑team pairs.
- **Sessions** – Active sessions for each user + expired ones.
- **Standings Cache** – 5 dummy entries (to be replaced later by live standings).

To verify:

```bash
php artisan tinker
>>> \App\Models\Team::count();   // 20
>>> \App\Models\Fixture::count(); // 380
>>> \App\Models\User::count();    // 11
```

---

## 🔄 How to re‑seed without losing real API data?

If you already seeded once and want to add more fake predictions or users without refetching the API (to save quota), run:

```bash
php artisan db:seed --class=UsersTableSeeder
php artisan db:seed --class=UserFavoriteTeamsTableSeeder
php artisan db:seed --class=PredictionsTableSeeder
php artisan db:seed --class=SessionsTableSeeder
php artisan db:seed --class=StandingsCacheTableSeeder
```

Each of these seeders is **duplicate‑safe** – they will not create duplicate entries.

---

## 🧪 Running the local development server

```bash
php artisan serve
```

Visit `http://127.0.0.1:8000`.

The routes are defined in `routes/web.php`. If you need to see all registered routes:

```bash
php artisan route:list
```

---

## 🗂️ Project structure (key folders)

| Folder | Contains |
| -------- | ---------- |
| `app/Models` | Eloquent models |
| `app/Services` | `ApiFootballService.php` |
| `database/migrations` | All table definitions |
| `database/seeders` | All seeders (real + fake data) |
| `database/factories` | Factories for generating fake data |
| `routes/web.php` | Web routes (authentication, predictions, standings, etc.) |
| `resources/views` | Blade templates (already prepared by the team) |

---

## ⚠️ Troubleshooting

### SSL certificate error (cURL error 60)

If you see `SSL certificate verify failed`, the API service already disables SSL verification for local environment. If it still occurs, add the following lines to your `php.ini`:

```ini
curl.cainfo = "C:\path\to\cacert.pem"
openssl.cafile = "C:\path\to\cacert.pem"
```

Download `cacert.pem` from [curl.se/docs/caextract.html](https://curl.se/docs/caextract.html).

### Duplicate entry errors

All seeders now use `firstOrCreate()` or uniqueness checks, so you can run them multiple times safely. If you ever get a duplicate error, simply run `php artisan migrate:fresh --seed` to start clean.

### API quota exhausted

The free API‑Football tier allows only 100 requests/day. Each full seeding consumes about 3–4 requests. If you exhaust your quota, wait 24 hours or use a different API key.

---

## 📬 Need help?

Contact the team lead or check the `README.md` for additional context.  
This guide is kept up‑to‑date with the current state of the `main` branch.

---

Happy coding! ⚽🧠
