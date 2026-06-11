# Laravel 12 Microservices

A skeleton Laravel 12 microservices API project with best practices for building scalable, maintainable microservices.

## Overview

This project provides a foundation for building microservices using Laravel 12. It includes:

- Clean architecture with separation of concerns
- Service layer for business logic
- Repository pattern for data access
- Base controllers with common API response methods
- Organized directory structure for microservices
- Sample routes and health check endpoint
- Ready-for-testing structure

## Requirements

- PHP 8.2 or higher
- Composer
- MySQL or compatible database
- Node.js (optional, for frontend assets)

## Installation

### 1. Clone or Download the Project

```bash
cd your-project-directory
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Configuration

```bash
cp .env.example .env
```

Edit `.env` and configure:
- Database connection details
- App URL and debug mode
- Mail and queue settings

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Run Migrations

```bash
php artisan migrate
```

### 6. Start Development Server

```bash
php artisan serve
```

Server will be available at `http://localhost:8000`

## Project Structure

```
Laravel-12-Microservices/
├── app/
│   ├── Http/
│   │   └── Controllers/          # API Controllers
│   ├── Models/                   # Eloquent Models
│   ├── Repositories/             # Data access layer
│   └── Services/                 # Business logic layer
├── config/                       # Application configuration
├── database/
│   └── migrations/               # Database migrations
├── routes/
│   └── api.php                   # API routes
├── tests/
│   ├── Feature/                  # Feature tests
│   └── Unit/                     # Unit tests
├── .env.example                  # Environment variables template
├── composer.json                 # PHP dependencies
└── README.md                     # This file
```

## Architecture

For detailed architecture documentation, see [ARCHITECTURE.md](ARCHITECTURE.md).

### Key Layers

1. **Controllers** - Handle HTTP requests
2. **Services** - Implement business logic
3. **Repositories** - Handle data access
4. **Models** - Define data structure

## API Endpoints

### Health Check

```
GET /api/v1/health
```

Response:
```json
{
  "status": "ok",
  "message": "Service is running",
  "timestamp": "2024-01-01T12:00:00Z"
}
```

## Development

### Running Tests

```bash
php artisan test
```

### Code Style

```bash
php artisan pint
```

### Creating a New Service

1. Create a Model in `app/Models/`
2. Create a Repository in `app/Repositories/`
3. Create a Service in `app/Services/`
4. Create a Controller in `app/Http/Controllers/`
5. Define routes in `routes/api.php`

## Database

### Creating a Migration

```bash
php artisan make:migration create_table_name_table
```

### Running Migrations

```bash
php artisan migrate
```

### Reverting Migrations

```bash
php artisan migrate:rollback
```

## Configuration

Key configuration files:
- `config/app.php` - Application configuration
- `.env` - Environment variables
- `config/database.php` - Database settings

## Deployment

### Production Setup

1. Set `APP_DEBUG=false` in `.env`
2. Run `composer install --no-dev`
3. Run migrations: `php artisan migrate --force`
4. Cache configuration: `php artisan config:cache`
5. Cache routes: `php artisan route:cache`

## Best Practices

- Keep controllers thin - move logic to services
- Use repositories for all database queries
- Write tests for all services and features
- Follow PSR-12 coding standards
- Use meaningful variable and method names
- Document complex business logic

## Troubleshooting

### Application Key Missing
```bash
php artisan key:generate
```

### Database Connection Error
- Verify database credentials in `.env`
- Ensure database server is running
- Check firewall rules

### Permission Denied Error
```bash
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

## Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Laravel Eloquent](https://laravel.com/docs/eloquent)
- [RESTful API Best Practices](https://restfulapi.net)
- [Microservices Architecture](https://microservices.io)

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Support

For issues and questions, create an issue in the project repository.
