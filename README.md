# Smart Talma

Laravel-style sales and inventory scaffold for Talma Switch Traders.

## Included MVP

- Branch-aware stock management
- Products and categories
- Customers with credit limits
- Sales with line items
- Payments and payment status tracking
- Customer ledger entries
- Basic dashboard and POS screen

## Project status

This workspace did not have `php`, `composer`, or the Laravel installer available, so this repository contains the application source scaffold and domain logic, but dependencies were not installed and the app was not executed locally.

## Next setup steps

1. Install PHP 8.2+ and Composer on this machine.
2. Run `composer install`
3. Create `.env` from `.env.example`
4. Run `php artisan key:generate`
5. Configure the database
6. Run `php artisan migrate --seed`
7. Run `php artisan serve`

## Core flow

1. Create branches, categories, products, and opening stock
2. Register customers where credit tracking is needed
3. Create sales from the POS screen
4. Stock is deducted automatically per branch
5. Payments are recorded and customer ledgers updated
