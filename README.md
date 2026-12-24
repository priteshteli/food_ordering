# Food Ordering System – Orders at Scale

## Overview
Laravel application for managing food orders at scale. The assignment module uses a separate MariaDB database named `food_ordering_scale`, keeping the original `food_ordering` database separate.

## Environment
- Laravel: 12.56.0
- Database: MariaDB 10.4.32
- Local URL: `http://127.0.0.1:8000`

## Setup
1. Install PHP, Composer, MariaDB/MySQL and required PHP extensions.
2. Create an empty database named `food_ordering_scale`.
3. Configure `.env` with your local database connection. Never include `.env` or credentials in the submission.
4. If you created the assignment schema manually, use `schema.sql` against a fresh empty database. Do not import it over your existing populated database.
5. Install dependencies with `composer install`.
6. Generate the assignment dataset:
   `php artisan app:generate-food-order-data`
7. Start the app:
   `php artisan serve`

## Main pages
- Order list: `/scale-orders`
- Create order: `/scale-orders/create`
- Sales report: `/scale-orders/report`

## Features
- Newest-first order listing with 25 records per page.
- Status, date-range and customer-mobile filters.
- Multi-item order creation in a database transaction.
- Server-side menu prices and total calculation.
- Order status updates.
- Date-range sales report with delivered revenue and top five menu items by quantity.

## Data generation result
Recorded run: 10,000 customers, 100 menu items, 500,000 orders and 1,000,000 order items in 192.54 seconds (about 3 minutes 13 seconds). Recorded peak memory: 34 MB.

## Important
Keep the original `food_ordering` database separate and unchanged. Do not submit `.env`, passwords, API keys, `vendor/` or `node_modules/`.
