# SweetBite Bakery Booking System

SweetBite Bakery is a Laravel-based bakery order management application. It provides a public ordering form and a simple order management interface for viewing, updating, and deleting submitted orders.

## Features

- Submit bakery and event order requests
- Record customer contact, pickup, delivery, and budget details
- Select products, flavours, sizes, and serving quantities
- View submitted orders
- Edit existing orders
- Delete orders
- Responsive Bootstrap-based interface

## Tech Stack

- PHP 7.3+ or PHP 8.0+
- Laravel 8
- MySQL
- Blade templates
- Bootstrap 5
- Laravel Mix

## Routes

| Method | URL | Description |
|---|---|---|
| `GET` | `/` | Bakery home page |
| `POST` | `/save` | Save a submitted order |
| `GET` | `/order` | List submitted orders |
| `GET` | `/admin/{id}` | Open an order for editing |
| `PATCH` | `/update/{id}` | Update an existing order |
| `DELETE` | `/delete/{id}` | Delete an existing order |

## Requirements

- PHP 7.3 or 8.0
- Composer
- Node.js and npm
- MySQL or another Laravel-supported database

## Installation

1. Clone or download the repository and open its root directory.

```bash
cd Tourism_booking_system-main
```

2. Install PHP dependencies.

```bash
composer install
```

3. Create the local environment file.

```bash
cp .env.example .env
```

On Windows Command Prompt, use:

```bat
copy .env.example .env
```

4. Generate the Laravel application key.

```bash
php artisan key:generate
```

5. Configure MySQL in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sweetbite
DB_USERNAME=root
DB_PASSWORD=
```

Create the `sweetbite` database in MySQL before continuing.

6. Run the database migrations.

```bash
php artisan migrate
```

7. Install front-end dependencies and build assets.

```bash
npm install
npm run dev
```

8. Start the Laravel development server.

```bash
php artisan serve
```

The application will be available at `http://127.0.0.1:8000`.

## Database

The main `orders` table stores customer and order information such as:

- Customer name, phone number, email, and WhatsApp
- Event and order type
- Pickup date and time
- Delivery location
- Product, flavour, size, and servings
- Budget, cake message, and design details

The migration is located at:

```text
database/migrations/2025_11_06_141729_create_orders_table.php
```

## Testing

Run the PHPUnit test suite with:

```bash
php artisan test
```

Or:

```bash
vendor/bin/phpunit
```

## Project Structure

```text
app/Http/Controllers/  HTTP controllers
app/Models/            Eloquent models
database/migrations/   Database migrations
resources/views/       Blade pages
routes/web.php         Web routes
public/                Public assets
tests/                 Automated tests
```

## Notes

- The existing implementation does not include authentication or authorization. Admin routes should be protected before deploying to a production environment.
- Review and normalize form field names between Blade views, the `Order` model, the controller, and the migration before adding or editing order fields.
- External Bootstrap and Bootstrap Icons assets are loaded by the Blade templates from CDNs.

## License

This project uses Laravel under the MIT license. Project-specific licensing can be added here if one is selected.
