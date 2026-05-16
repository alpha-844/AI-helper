# Database Setup Guide (Updated)

## Overview

We now use **Artisan sync commands** to populate leagues, teams, and fixtures from the API‑Football service.  
Seeders are **only used for test data** (users, predictions, favorites, sessions, standings cache).

This approach is reliable, respects API rate limits, and works with Laravel 13.

---

## 1. Fresh Installation – Complete Setup

```bash
# 1. Run migrations (creates empty tables)
php artisan migrate:fresh

# 2. Sync leagues, teams, and fixtures (5 major leagues)
php artisan sync:all --leagues=39,140,135,78,61 --season=2024

# 3. Seed test data (users, predictions, etc.)
php artisan db:seed
```

After these steps, your database contains:

- Leagues: Premier League, La Liga, Serie A, Bundesliga, Ligue 1
- Teams: 20 teams per league (19 for some leagues)
- Fixtures: 380 per league (historical data – 2024 season)
- Users: 10 random + admin (`admin` / `admin123`)
- Predictions: 100 random user‑fixture predictions
- User favorite teams, sessions, standings cache

Start the server: `php artisan serve`  
Visit `/fixtures` – the league filter dropdown will show all five leagues.

---

## 2. Individual Sync Commands

| Command | Purpose |
| --------- | --------- |
| `php artisan leagues:sync --leagues=ID,ID --season=YEAR` | Fetch and store leagues |
| `php artisan teams:sync --leagues=ID,ID --season=YEAR` | Fetch teams (requires leagues to exist) |
| `php artisan fixtures:sync --leagues=ID,ID --season=YEAR` | Fetch fixtures (requires teams to exist) |
| `php artisan sync:all --leagues=ID,ID --season=YEAR` | Run all three in sequence (with built‑in delays) |

**Example (add a new league later):**

```bash
php artisan leagues:sync --leagues=61
sleep 2
php artisan teams:sync --leagues=61
sleep 2
php artisan fixtures:sync --leagues=61
```

---

## 3. Handling API Rate Limits (Free Tier)

The free API‑Football plan allows ~10‑15 requests per minute. Each sync command makes **1 request per league** (for leagues, teams, fixtures). To stay within limits:

- Use `sync:all` – it already adds 2‑second pauses between the three stages.
- If you need to sync fixtures for many leagues, run them one by one with `sleep 2`.

**Bash one‑liner for fixtures:**

```bash
for league in 39 140 135 78 61; do
    php artisan fixtures:sync --leagues=$league
    sleep 2
done
```

If you exceed the rate limit, wait 60 seconds and retry.

---

## 4. What About the Old Seeders?

The seeders `LeaguesTableSeeder`, `TeamsTableSeeder`, and `FixturesTableSeeder` are **no longer used** for API data. They are kept for reference but **not called** by `DatabaseSeeder`.  
`DatabaseSeeder` now only seeds test data (users, predictions, etc.) and sets `$seedApiData = false`.

If you ever need the original England‑only setup (fallback), you can run the seeders manually, but this is **not recommended** for the current project.

---

## 5. Troubleshooting

### “League with api_league_id = X not found”

Run `leagues:sync` for that league first.

### “Skipping fixture: home or away team not found”

Run `teams:sync` for that league first.

### Rate limit errors

Wait 60 seconds and retry. Use `sleep(2)` between commands.

### No fixtures appear after sync

- The 2024 season is finished, so all fixtures have `status = 'FT'`.  

- On the fixtures page, change the status filter from **“Scheduled”** to **“Finished”** or **“All Matches”**.

### League filter shows many English leagues

You accidentally ran the old seeders. Drop the database and re‑run the sync commands.

---

## 6. Summary of Commands

| Action | Command |
| -------- | --------- |
| Reset database | `php artisan migrate:fresh` |
| Full sync (leagues + teams + fixtures) | `php artisan sync:all --leagues=39,140,135,78,61 --season=2024` |
| Seed test data | `php artisan db:seed` |
| One‑stop fresh start | `php artisan migrate:fresh && php artisan sync:all && php artisan db:seed` |

---

### *Last updated: May 2026*
