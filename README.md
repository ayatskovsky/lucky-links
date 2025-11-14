# Laravel Project Setup with SQLite

## Requirements

- **PHP**: >= 8.3
- **Composer**: Latest version
- **Node.js**: Latest stable version (for frontend assets)
- **SQLite**: Included with PHP by default (PDO SQLite extension enabled)

## Installation Instructions

### 1. Clone the repository

`git clone https://github.com/ayatskovsky/lucky-links.git`

`cd lucky-links`

### 2. Install PHP dependencies with Composer
Make sure your PHP version is 8.3 or higher:
Install Composer dependencies:
`composer install`

### 3. Install Node.js dependencies and build assets
`npm install`

`npm run dev`

### 4. Configure environment variables

Create a copy of the example environment file:

`cp .env.example .env`

### 5. Configure SQLite database

In your `.env` file, set the database connection to SQLite:

`DB_CONNECTION=sqlite`

`DB_DATABASE=/full/path/to/your/database/database.sqlite`


### 6. Generate application key
`php artisan key:generate`

### 7. Run database migrations
`php artisan migrate`

### 8. Run the application locally
`php artisan serve`
