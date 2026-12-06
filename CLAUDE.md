# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project

DevAssess is a Laravel 12 (PHP 8.2+) app for assessing developers through timed exams. Admins create fields (e.g. Backend, Frontend), exams, and questions. Developers browse active exams, take them, and see results. The README is the stock Laravel README and says nothing specific to this project.

## Commands

Local (host PHP):
- `composer setup`: install deps, create `.env`, generate the key, migrate, and build assets
- `composer dev`: run `artisan serve`, the queue listener, `pail` logs, and Vite together
- `composer test` or `php artisan test`: run the test suite
- `php artisan test --filter=SomeTest` (or `--filter=test_method_name`): run a single test
- `vendor/bin/pint`: format PHP (Laravel Pint)
- `php artisan migrate:fresh --seed`: reset the DB. The seeder only creates `test@example.com`, whose role defaults to `developer`. No admin is seeded, so create one with tinker (`role => 'admin'`).

Docker (`docker-compose.yml`):
- `docker compose up -d`: starts Apache+PHP 8.3 on :8000, MySQL 8 on host port 3307 (db `laravel_db`), and phpMyAdmin on :8080
- Run artisan inside the container: `docker compose exec app php artisan ...`

The working `.env` uses MySQL. `.env.example` defaults to SQLite. Tests use in-memory SQLite (`phpunit.xml`), so migrations must stay SQLite-compatible.

## Architecture

**Two roles, one `users` table.** `users.role` is an enum (`admin` | `developer`). The `role:<name>` middleware alias (`app/Http/Middleware/EnsureRole.php`, registered in `bootstrap/app.php`) gates route groups:
- Developer routes are at the root (`/`, `/exams`, `/exams/{exam}/instructions`, ...), with route names `developer.*`.
- Admin routes use the `/admin` prefix and route names `admin.*`.
- After login, and via `redirectUsersTo` when a logged-in user hits a guest-only route such as `/login`, users go to `admin.dashboard` or `developer.dashboard` based on role. `AuthController::login` also rejects users with `is_active = false`.

**Controllers are split by role namespace:** `App\Http\Controllers\Admin\*` and `App\Http\Controllers\Developer\*`. Both have an `ExamController`, so `routes/web.php` aliases the developer one as `DevExamController`.

**Work in progress:** many routes in `routes/web.php` are still closures that return static Blade views with mock data (exams-management, fields-management, developers, developer-results, the exam-taking page `/exam`, `/result`, exams-history, profiles). Wiring a page to real data usually means adding a controller method and replacing the closure.

**Domain model** (`app/Models`):
- `Field` → hasMany `Exam`
- `Exam` (belongs to `Field` and to its creator `User` via `created_by`) → hasMany `Question` → hasMany `QuestionOption` (`is_correct` flag)
- `ExamResult` is one attempt by a user at an exam. It has `started_at` / `expires_at` / `submitted_at`, `status` (`in_progress` | `submitted` | `expired`), `score`, `total_marks`, `percentage`, and `passed`. It hasMany `ExamAnswer`, which is unique per (result, question) and stores `selected_option_id`, `is_correct`, and `marks_awarded`.
- Question `type` is `mcq` or `true_false`. True/false questions are stored as two options, "True" and "False".
- `level` (`junior` | `mid` | `senior`) appears on both exams and users.
- Availability logic lives in model helpers: `Exam::isAvailableNow()` checks `is_active` plus the `starts_at`/`ends_at` window, and `ExamResult::isExpired()` checks expiry.
- `User`, `Field`, `Exam`, and `Question` use SoftDeletes. `QuestionOption`, `ExamResult`, and `ExamAnswer` do not.

**Exam creation** (`Admin\ExamController::store`): one form posts the exam with a nested `questions[i][type|question_text|mark|correct_option|options[]]` array. `correct_option` is an index into `options`. The controller validates that index, then creates the exam, its questions, and their options in a single `DB::transaction`. The `action` field (`draft` / `publish`) decides `is_active`. The question builder UI is vanilla JS in `resources/views/admin/create-exam.blade.php`.

## Frontend

- Pages use Blade with Bootstrap 5, Bootstrap Icons, SweetAlert2, and Chart.js, all loaded from CDN. They do not use the Vite/Tailwind pipeline, even though `resources/css/app.css` and `vite.config.js` exist.
- Layouts: `layouts/admin/master` (head, sidebar, footer; each page includes `layouts.admin.navbar` itself) and `layouts/developer/master`. Pages fill `@section('content')` and can add per-page assets through `@section('css')` and `@section('js')`.
- Role-specific stylesheets are plain static files in `public/admin/css/style.css` and `public/developer/css/style.css`, loaded with `asset()`.
