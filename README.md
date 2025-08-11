# Laravel Posts Management System

A comprehensive Laravel application with JWT authentication, posts management, and admin panel.

## Features

- **Clean Architecture**: Service Layer Pattern + Repository Pattern
- **Code Reusability**: Extensive use of Traits for shared logic
- **Authentication**: JWT-based with mobile login
- **Posts Management**: CRUD operations for posts
- **Admin Panel**: Complete CRUD operations for users and posts using AdminLTE
- **API Endpoints**: RESTful APIs for all operations
- **Responsive Design**: Bootstrap-based responsive UI
- **Telescope Integration**: Complete monitoring

## Tech Stack

- **Framework**: Laravel 12.x
- **Authentication**: JWT (php-open-source-saver/jwt-auth)
- **Admin Panel**: AdminLTE 3.x
- **Database**: MySQL
- **Monitoring**: Laravel Telescope

### Architecture
- **Service Layer Pattern** (Business logic separation)
- **Repository Pattern** (Data access abstraction)
- **Traits** (For cross-cutting concerns)
- **DTOs** (Data Transfer Objects for API requests)
- 
## Requirements

- PHP >= 8.1
- Composer
- Node.js & NPM
- MySQL

## Installation

```bash
# Clone repository
git clone https://github.com/bassemelshewy/posts-management-system.git
cd laravel-posts-system

# Install dependencies
composer install
npm install && npm run build

# Setup environment
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```
## Database Setup
```bash
# Configure your database in .env file
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel_posts
# DB_USERNAME=root
# DB_PASSWORD=

# Run migrations and seed the database
php artisan migrate --seed
```

## Running the Application
```bash
php artisan serve
```
## Default Admin Account

- **mobile_number**: 01234567890
- **Password**: password

## API Documentation
- **API endpoints are available in Postman collection (included in /docs folder)**
