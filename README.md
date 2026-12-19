# Chiaro

A skill-based job-matching platform built with Laravel 11 and PostgreSQL (hosted on Supabase). Built as a Database Systems and Web Technology course project by a team of two.

## Features

**Job seekers**
- Register, log in, and add skills to their profile
- Browse active jobs ranked by match percentage, with matched and missing skills shown for each
- View job details and apply

**Recruiters**
- Register, log in, and post job offers with required skills
- Verified Bench: for each job, the system gathers the top-matching candidates and recruiters choose from that list. Candidates are ranked by match percentage; only premium, active job seekers appear, with a default minimum match of 30%.

**Admin**
- Dashboard overview of the platform
- Review pending recruiter registrations and approve or reject them
- View all users, all jobs, and all applications

## How matching works

Matching is rule-based skill overlap, not machine learning:

```
match % = (skills the job lists that the user has / total skills the job lists) x 100
```

A job with no listed skills scores 0%. All listed skills are weighted equally; the `is_required` flag and proficiency levels are stored in the database but are not used in the score.

## Tech stack

- Laravel 11 (PHP), Blade views
- PostgreSQL on Supabase (migrated from MySQL)

## Team

- **Areeha Fatima**: backend logic, skill-matching service, and the MySQL to Supabase database migration
- **Saba**: frontend

## Setup

Requires PHP 8.2+ and Composer.

```bash
git clone https://github.com/AreehaFatima27/Chiaro.git
cd Chiaro
composer install
cp .env.example .env        # on Windows: copy .env.example .env
```

Open `.env` and fill in your own Supabase PostgreSQL details (`DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`). Then run:

```bash
php artisan key:generate
php artisan migrate
php artisan serve
```

## Known limitations

- Exact skill matching only, so "JS" and "JavaScript" would count as different skills
- Match scores are computed per job with separate database queries, which is fine at course-project scale but would need optimizing for large datasets

## Status

Course project, not production software.