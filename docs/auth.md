# Auth notes

This is a write-up of how login/register/admin works in the Laravel side of the project, and roughly what we did to get here. I'm keeping it short — if you want the full picture, just open the files mentioned and read them. They're small.

## What we picked

We went with **Laravel Breeze (Blade stack)**. It's the official starter scaffold from the Laravel team, server-rendered with Blade, no SPA. It gives you working register/login/logout pages, plus password reset and email verification scaffolding, out of the box.

We picked it because:

- The PHP version of matchmind already does server-rendered pages with form posts, so Blade matches the mental model. No new JS framework to learn.
- Breeze is small. It drops about 20 files in and that's it — no hidden magic, you can read everything.
- The alternatives (Jetstream, Fortify alone, Sanctum/Passport) were either heavier than we need or aimed at SPAs and APIs.

We did **not** install PHP locally. The whole thing runs in Docker (see `Dockerfile` and `docker-compose.yml`).

## What's running

| What | Where | URL |
| --- | --- | --- |
| App (PHP 8.3 + Apache) | container `matchmind-laravel-app` | http://localhost:8000 |
| MySQL 8 | container `matchmind-laravel-db` | host port `3307` (avoids clashing with the PHP project's MySQL on 3306) |
| phpMyAdmin | container `matchmind-laravel-phpmyadmin` | http://localhost:8082 |
| Vite dev server | inside the app container | http://localhost:5173 |

To bring it all up: `docker compose up -d`.
To stop it: `docker compose down`.

There's a test user already in the DB: **alice** / `alice@example.com` / `Password123!` (role: admin).

## How a request flows

The same as any Laravel app, but for the parts we touched:

1. Browser hits `/login`, gets the Blade form (`resources/views/auth/login.blade.php`).
2. User submits → `POST /login` → `Auth\AuthenticatedSessionController@store`.
3. Controller asks our `Auth\LoginRequest` to validate + authenticate. If it fails, validation errors come back to the form.
4. On success, Laravel writes the user ID into the session, regenerates the session ID (anti-fixation), and 302s to `/dashboard`.
5. Subsequent requests to anything inside the `auth` middleware group check the session cookie. No token, no access — you get bounced to `/login`.

Logout is the inverse: `Auth::logout()` + invalidate session + regenerate CSRF token.

## The pieces, in plain English

### `User` model (`app/Models/User.php`)

Two things worth knowing:

- `'password' => 'hashed'` cast. This means whenever you assign `$user->password = 'plaintext'`, Eloquent bcrypts it on the way in. So we never call `Hash::make()` anywhere — assignments handle it.
- `'role' => UserRole::class` cast. The `role` column is a string in the DB but in PHP it's the `UserRole` enum (`USER` or `ADMIN`). That gives us typed comparisons like `$user->role === UserRole::ADMIN` instead of stringly-typed `=== 'admin'`.

There's a tiny `isAdmin()` helper for readability.

### `UserRole` enum (`app/Enums/UserRole.php`)

Just `USER = 'user'` and `ADMIN = 'admin'`. PHP 8.1 backed enum. The string values are what land in the DB.

### `LoginRequest` (`app/Http/Requests/Auth/LoginRequest.php`)

This is where the "log in with username **or** email" bit lives. The form has a single field called `login`. The request looks at the value, runs `filter_var($value, FILTER_VALIDATE_EMAIL)`, and decides whether to attempt with `['email' => $value, ...]` or `['username' => $value, ...]`. Same trick the PHP version uses, just wrapped in a Laravel FormRequest.

It also rate-limits failed attempts: 5 strikes (per IP + login combo) and you're locked out for a minute. The `Lockout` event fires when that happens.

### `RegisterRequest` (`app/Http/Requests/Auth/RegisterRequest.php`)

Validates:

- `username` — 3-50 chars, regex `^[A-Za-z0-9_.-]+$`, must be unique
- `email` — valid email, lowercase, max 100, unique
- `password` — must be confirmed, plus Laravel's default password rules (`Password::defaults()`)

Then the controller does `User::create([...])` with the validated data and `event(new Registered($user))` so the email-verification listener can fire if you ever turn it on. After that, `Auth::login($user)` and redirect to `/dashboard`.

### `ProfileUpdateRequest` (`app/Http/Requests/ProfileUpdateRequest.php`)

Same shape as register but for the profile edit page. The unique rule ignores the current user's own row (otherwise you couldn't save the form without changing your username).

### Authorization — Gates and Policies

Two layers:

**Coarse-grained** (page-level admin check). In `AppServiceProvider::boot()`:

```php
Gate::define('admin', fn (User $user) => $user->isAdmin());
```

Routes that need admin use `->middleware('can:admin')`. That's how `/admin` is protected.

**Fine-grained** (resource-level ownership). `app/Policies/PredictionPolicy.php` defines who can do what to a `Prediction`:

- `viewAny` — anyone logged in
- `view` — owner or admin
- `create` — anyone logged in
- `update` / `delete` — owner only

Right now the `PredictionApiController` filters by `user_id = auth()->id()` directly in queries, which works but doesn't actually call into the policy. If we want defence-in-depth we should add `$this->authorize('update', $prediction)` calls. Not done yet — flagged for later.

### Routes (`routes/web.php` + `routes/auth.php`)

Three buckets:

- **Public**: `/`, `/leaderboard`, `/standings`
- **Auth required**: `/dashboard`, `/fixtures`, `/predictions/*`, `/my-predictions`, `/profile/*`, the prediction API
- **Auth + admin**: `/admin`

The Breeze auth routes (login, register, logout, password reset, email verify) are pulled in at the bottom via `require __DIR__.'/auth.php'`.

## Things that bit us along the way

A few things that broke and how we got past them, so future-you doesn't waste time on the same stuff:

- **MySQL port 3306 was already taken** by the other matchmind project. Fixed by renaming the host-port var in `docker-compose.yml` to `DB_HOST_PORT` (defaults to 3307). The container still talks to MySQL on 3306 internally; only the host-side mapping changed.
- **Vite build failed** because Breeze's `app.js` imports `./bootstrap` but `resources/js/bootstrap.js` didn't exist. Created it with the standard axios setup and `npm install axios`.
- **Breeze overwrote `routes/web.php` and `ProfileController.php`** when we ran `php artisan breeze:install`. We had to manually merge our existing prediction routes back in. Kept Breeze's `ProfileController` because that one is the right one for the `/profile` CRUD pages.
- **`password_reset_tokens` table was missing** because the project skeleton had been customized and the default migration never landed. Wrote a small migration for it.
- **Breeze's `RegisteredUserController` used a `name` field** but our schema uses `username`. Swapped the controller and the views over.
- **`/admin` returned 500 after we promoted alice.** The legacy `placeholder.blade.php` was still using `@extends('layouts.app')` but Breeze had replaced `layouts/app.blade.php` with a component-style layout that expects `$slot`. Rewrote the placeholder as `<x-app-layout>` and it was fine.

## How to verify it works

If you don't trust it, here's the smoke test we use. Open a terminal:

```bash
# public pages should be 200
curl -sI http://localhost:8000/login | head -1
curl -sI http://localhost:8000/register | head -1

# guest hitting protected pages should redirect to /login
curl -sI http://localhost:8000/dashboard | head -1   # 302
curl -sI http://localhost:8000/admin | head -1       # 302
```

For the full login flow we have a longer curl script (with cookie jar + CSRF token extraction) — easier to just open http://localhost:8000 in a browser and click through it though.

## Comparison to the PHP matchmind project

The two systems do the same things — username-or-email login, hashed passwords, sessions, CSRF, role-based admin checks. The main differences:

- The PHP one is a JSON API consumed by JavaScript. The Laravel one is server-rendered Blade with form posts. Same auth model under the hood, different presentation.
- Validation in PHP is hand-rolled `if`s; in Laravel it's FormRequest classes.
- Hashing in PHP is an explicit `password_hash()` call; in Laravel it's the `'hashed'` cast on the model.
- CSRF in PHP is a custom `bin2hex(random_bytes(32))` + `hash_equals`. In Laravel it's the built-in `VerifyCsrfToken` middleware.
- Admin check in PHP is `$_SESSION['role'] === 'admin'`. In Laravel it's a `Gate::define('admin', ...)` that you attach to routes via `middleware('can:admin')`.
- Resource-level authz in PHP is inline checks inside each endpoint. In Laravel we have a `PredictionPolicy` class for it (though we still need to actually call into it from the controllers — see above).
- Login rate limiting and password reset / email verification scaffolding come for free with Breeze; the PHP version doesn't have them.

## Loose ends

Stuff we know about but haven't done:

- Actually call `$this->authorize(...)` from `PredictionApiController` so the `PredictionPolicy` gets exercised. Right now it's only enforced indirectly via query scoping.
- If we want email verification, add `implements MustVerifyEmail` to `User`. The Breeze scaffolding for it is already there.
- `UserFactory` should probably be updated to seed roles when we start writing more feature tests.

That's it. Anything fuzzy in here, just open the file mentioned — the code is small enough to read directly.
