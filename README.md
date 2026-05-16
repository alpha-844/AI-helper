# MatchMind — Sports Match Predictor

---

## Table of Contents

1. [Project Overview](#project-overview)
2. [Tech Stack](#tech-stack)
3. [Project Structure](#project-structure)
4. [Getting Started](#getting-started)
5. [Running the App](#running-the-app)
6. [Running Tests](#running-tests)
7. [Git Workflow](#git-workflow)

---

## Project Overview

**MatchMind** is a football match prediction Single-Page Application (SPA) migrated from plain PHP/MySQL into a full **Laravel MVC** project.

Users can:
- 🔐 Register & login securely
- 📅 Browse upcoming Premier League fixtures (live from API-Football)
- 🎯 Submit score predictions before kickoff
- 📊 View live league standings
- 🏆 Compete on the community leaderboard
- 📈 Track personal prediction history and accuracy

**Scoring system:**
| Result | Points |
|--------|--------|
| Exact scoreline | **3 pts** |
| Correct outcome (win/draw/loss) | **1 pt** |
| Wrong | **0 pts** |

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Framework | Laravel 11 |
| Language | PHP 8.2+ |
| Database | MySQL  |
| Frontend | Blade Templates + vanilla JS (AJAX/fetch) |
| Third-Party API | [API-Football v3](https://www.api-football.com) |
| Testing | PHPUnit / Laravel Feature & Unit Tests |
| Version Control | Git + GitHub |

---

## Project Structure

```
matchmind-laravel/
│
├── .env.example                        ← copy to .env and fill in your keys
├── .gitignore
├── README.md
├── Team_Members.txt
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── HomeController.php
│   │   │   ├── FixtureController.php
│   │   │   ├── PredictionController.php
│   │   │   ├── StandingsController.php
│   │   │   ├── LeaderboardController.php
│   │   │   ├── ProfileController.php
│   │   │   └── AdminController.php
│   │   ├── Requests/
│   │   │   ├── RegisterRequest.php
│   │   │   ├── LoginRequest.php
│   │   │   └── StorePredictionRequest.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Fixture.php
│   │   ├── Prediction.php
│   │   ├── Team.php
│   │   ├── League.php
│   │   └── UserFavoriteTeam.php
│   └── Services/
│       └── ApiFootballService.php
│
├── database/
│   ├── migrations/
│   │   ├── 2026_01_01_create_leagues_table.php
│   │   ├── 2026_01_02_create_teams_table.php
│   │   ├── 2026_01_03_create_users_table.php
│   │   ├── 2026_01_04_create_fixtures_table.php
│   │   ├── 2026_01_05_create_predictions_table.php
│   │   ├── 2026_01_06_create_user_favorite_teams_table.php
│   │   └── 2026_01_07_create_sessions_table.php
│   └── database.sqlite                 ← required for submission
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php
│       │   └── partials/
│       │       ├── header.blade.php
│       │       └── footer.blade.php
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── home/
│       │   └── index.blade.php
│       ├── fixtures/
│       │   └── index.blade.php
│       ├── predictions/
│       │   └── create.blade.php
│       ├── standings/
│       │   └── index.blade.php
│       ├── my-predictions/
│       │   └── index.blade.php
│       ├── leaderboard/
│       │   └── index.blade.php
│       ├── profile/
│       │   └── edit.blade.php
│       └── admin/
│           └── index.blade.php
│
├── routes/
│   ├── web.php
│   └── api.php
│
├── public/
│   └── assets/
│       ├── css/
│       │   └── main.css
│       └── js/
│           ├── app.js
│           ├── fixtures.js
│           ├── leaderboard.js
│           └── predictions.js
│
├── config/
│   └── services.php
│
└── tests/
    ├── Feature/
    │   └── PredictionTest.php
    └── Unit/
        ├── ValidationTest.php
        └── ScoringTest.php
```

---

## Getting Started

### Prerequisites

Make sure you have installed:
- PHP >= 8.2
- Composer
- Git

### Installation

```bash
# 1. Clone the repository
git clone https://github.com/YOUR_ORG/matchmind-laravel.git
cd matchmind-laravel

# 2. Install PHP dependencies
composer install

# 3. Copy environment file
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Set your API key and DB settings in .env (see Environment Setup below)

# 6. Run migrations
php artisan migrate

# 7. Start the development server
php artisan serve
```

Visit: **http://127.0.0.1:8000**

---

## Running the App

```bash
# Development server
php artisan serve

# Clear all caches (use when something seems stale)
php artisan optimize:clear

# View all registered routes
php artisan route:list
```

---

## Running Tests

```bash
# Run ALL tests
php artisan test

# Run only Feature tests
php artisan test --testsuite=Feature

# Run only Unit tests
php artisan test --testsuite=Unit

# Run a specific test file
php artisan test tests/Feature/PredictionTest.php

# Run with coverage (requires Xdebug)
php artisan test --coverage
```


---

## Git Workflow

### Branch naming

```
main                        ← stable, protected
feature/member-1-setup
feature/member-2-auth
feature/member-3-home
feature/member-4-fixtures
feature/member-5-predictions
feature/member-6-standings
feature/member-7-my-predictions
feature/member-8-leaderboard
feature/member-9-profile-admin-tests
```
