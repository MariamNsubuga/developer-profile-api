# Developer Profiles API

## Setup Instructions

1. Clone this repository
2. Copy `.env.example` to `.env` and configure your database
3. Install dependencies: `composer install`
4. Generate app key: `php artisan key:generate`
5. Run migrations: `php artisan migrate`
6. Seed database: `php artisan db:seed`
7. Start server: `php artisan serve`

## APIs

-   `GET /api/profiles` - List profiles
-   `POST /api/profiles` - Create profile
-   `GET /api/profiles/{id}` - Get profile
-   `PUT /api/profiles/{id}` - Update profile
-   `DELETE /api/profiles/{id}` - Delete profile
-   `GET /api/profiles/search/{query}` - Search profiles

## Running Tests

`php artisan test`
