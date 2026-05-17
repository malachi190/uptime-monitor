# Uptime Monitor API

A Laravel-based REST API that monitors site URLs for uptime/downtime and sends email notifications on status changes.

## What it does

- Users register and add URLs they want to monitor
- The system periodically checks each URL based on a configurable interval
- If a site goes down (after hitting a failure threshold), a notification is sent
- If it recovers, another notification is sent
- Users can view current status and check history for any monitored URL

---

## Requirements

- PHP 8.2+
- MySQL
- Redis
- Composer

---

## Setup

Clone the repo and install dependencies:

```bash
git clone https://github.com/malachi190/uptime-monitor.git
cd uptime-monitor
composer install
```

Copy the environment file and generate the app key:

```bash
cp .env.example .env
php artisan key:generate
```

Configure your `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_db
DB_USERNAME=your_user
DB_PASSWORD=your_password

CACHE_STORE=redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=465
MAIL_ENCRYPTION=ssl
MAIL_USERNAME=your@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_FROM_ADDRESS=your@gmail.com
MAIL_FROM_NAME="Uptime Monitor"
```

Run migrations:

```bash
php artisan migrate
```

---

## Running

Start the queue worker to handle notifications:

```bash
php artisan queue:work
```

Start the scheduler to run monitor checks:

```bash
php artisan schedule:work
```

---

## How monitoring works

Each monitor has a `check_interval` (in minutes) and a `threshold` (number of consecutive failures before marking as down). The scheduler runs every minute and only processes monitors whose interval has elapsed since the last check. Failure counts are tracked in Redis so no extra DB columns are needed.

---

## Libraries

**[Laravel Sanctum](https://laravel.com/docs/sanctum)** — handles API authentication via tokens. Lightweight and straightforward for SPA/mobile API auth without the overhead of Passport.

**[Predis](https://github.com/predis/predis)** — pure PHP Redis client. Used instead of the `phpredis` extension so there's no system level dependency to install, just a composer package.

---

## Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/add-user` | Register a new user |
| POST | `/api/authenticate` | Login and get token |
| GET | `/api/monitors` | List all monitors |
| POST | `/api/monitors` | Add a new URL to monitor |
| GET | `/api/monitors/{id}/history` | View check history |