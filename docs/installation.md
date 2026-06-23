# Installation

This guide explains how to install and run the Contact Management System locally on Windows using Laravel Herd.

## Prerequisites

Before you begin, ensure the following software is installed on your machine:

* PHP 8.2 or later
* Composer
* Node.js (LTS version recommended)
* Git
* Local Development Setup [(Laravel Herd)](https://herd.laravel.com)
* MySQL or MariaDB Server

## Clone the Repository

Clone the repository into your local development environment (C:\Users\Username\Herd) and navigate to the project directory.

```bash
git clone https://github.com/rabbitmaid/contact_management_system.git

cd contact_management_system
```

## Install PHP Dependencies

Install all Composer dependencies:

```bash
composer install
```

## Install Frontend Dependencies

Install all Node.js dependencies:

```bash
npm install
```

## Environment Configuration

Create a copy of the example environment file:

```bash
copy .env.example .env
```

Generate a new application key:

```bash
php artisan key:generate
```

Open the `.env` file and update the application settings:

```env
APP_NAME="Contact Management System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://contact_management_system.test
```

## Database Configuration

Update the database credentials in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=contact_management_system
DB_USERNAME=root
DB_PASSWORD=
```

Create the database:

```sql
CREATE DATABASE contact_management_system;
```

## Run Database Migrations

Execute all database migrations:

```bash
php artisan migrate
```

If seeders are available:

```bash
php artisan migrate --seed
```

## Create Storage Link

If the application uses file uploads, create the storage symlink:

```bash
php artisan storage:link
```

## Build Frontend Assets

For local development:

```bash
npm run dev
```

For production builds:

```bash
npm run build
```

## Running the Application with Laravel Herd

Laravel Herd automatically serves Laravel applications without requiring additional web server configuration.

Once the project has been cloned and dependencies installed:

1. Open Laravel Herd.
2. Ensure the project directory is inside a parked folder or linked through Herd.
3. Herd will automatically generate a local domain.

Example:

```text
http://contact_management_system.test
```

Open the generated URL in your browser to access the application.

## Verify Installation

After installation, verify that:

* The application loads successfully.
* Database migrations completed without errors.
* Authentication pages are accessible.
* Frontend assets are compiling correctly.
* File uploads function correctly (if enabled).

## Troubleshooting

### Composer Dependencies

If packages fail to install:

```bash
composer update
```

### Frontend Dependencies

If Node modules become corrupted:

```bash
rm -rf node_modules
npm install
```

### Clear Application Cache

```bash
php artisan optimize:clear
```

### Rebuild Frontend Assets

```bash
npm run build
```

## Next Steps

After installation is complete, proceed to the configuration and usage documentation for additional setup instructions.
