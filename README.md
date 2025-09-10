# Product Management System

A Laravel 12-based web application for managing products, including CRUD operations, and RESTful API support.

## Features
- Product CRUD (Create, Read, Update, Delete)
- User authentication
- RESTful API endpoints
- Database migrations and seeders
- Responsive UI (Blade templates)
- Built with Laravel 12

## Requirements
- PHP >= 8.1
- Composer
- SQLite/MySQL/PostgreSQL (default: SQLite)
- Node.js & npm (for frontend assets)

## Installation

1. **Clone the repository:**
   ```sh
   git clone https://github.com/codeshabi/laravel-product-management.git
   cd laravel-product-management
   ```

2. **Install PHP dependencies:**
   ```sh
   composer install
   ```

3. **Install Node dependencies:**
   ```sh
   npm install
   ```

4. **Copy and configure environment file:**
   ```sh
   cp .env.example .env
   # Edit .env as needed (DB, APP_KEY, etc.)
   php artisan key:generate
   ```

5. **Run migrations and seeders:**
   ```sh
   php artisan migrate --seed
   ```

6. **Build frontend assets:**
   ```sh
   npm run build
   ```

7. **Start the development server:**
   ```sh
   php artisan serve
   ```
   Visit [http://localhost:8000](http://localhost:8000)

## Project Structure
- `app/Models` - Eloquent models (Product, User)
- `app/Http/Controllers` - Controllers for web/API
- `database/migrations` - Database schema
- `database/seeders` - Seed data
- `resources/views` - Blade templates
- `routes/web.php` - Web routes
- `routes/api.php` - API routes

## Testing
Run tests with:
```sh
php artisan test
```

## License
This project is open-source and available under the [MIT license](LICENSE).
