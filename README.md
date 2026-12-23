# YUTA API

PHP/Laravel backend for the YUTA API Android client and administration panel.

## Stack
- PHP 8.2+
- Laravel 12
- MySQL 8+
- Laravel Sanctum for API authentication
- Laravel Socialite for Google sign-in
- Android client: Flutter (separate client project)

## Planned modules
- Google authentication and user profiles
- Automatic customer API-key issuance, revocation and rotation
- Usage metering, request history and daily limits
- Daily/weekly/monthly subscriptions and pay-per-request wallet
- Payment records and admin approval workflow
- Token/account source inventory with per-file capacity and aggregate availability
- Role-protected admin APIs, audit logs and system settings
- Secure gateway to the existing upstream API (upstream secrets stay server-side)

## Local setup
1. Install PHP 8.2+, Composer and MySQL.
2. Run `composer install`.
3. Copy `.env.example` to `.env` and configure database and Google OAuth values.
4. Run `php artisan key:generate`.
5. Run `php artisan migrate`.
6. Start with `php artisan serve`.

Do not commit real credentials, API keys, OAuth secrets, production URLs containing secrets, or customer data.

## Current status
Initial Laravel 12 backend foundation. Authentication, database migrations, billing, admin workflows and upstream API integration are being implemented in phases; this repository is not yet production-ready.
